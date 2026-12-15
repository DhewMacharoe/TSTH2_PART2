<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\WorkAnniversaryNotification;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WorkAnniversaryNotificationService
{
    /**
     * Check employees whose join_date anniversary matches today and dispatch
     * annual work anniversary notifications (1 tahun, 2 tahun, dst.).
     */
    public static function checkAndDispatchTodayAnniversaries(): int
    {
        $authSchema = Schema::connection('mysql_auth');
        if (!$authSchema->hasTable('users')) {
            return 0;
        }

        if (DB::connection('mysql_auth')->transactionLevel() === 0 && !$authSchema->hasColumn('users', 'join_date')) {
            $authSchema->table('users', function (Blueprint $table) use ($authSchema) {
                if ($authSchema->hasColumn('users', 'join_year')) {
                    $table->date('join_date')->nullable()->after('join_year');
                } else {
                    $table->date('join_date')->nullable();
                }
            });
        }

        $appSchema = Schema::connection('mysql_auth');
        if (DB::connection('mysql_auth')->transactionLevel() === 0 && !$appSchema->hasTable('notifications')) {
            $appSchema->create('notifications', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('type');
                $table->morphs('notifiable');
                $table->text('data');
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }

        $today = Carbon::today('Asia/Jakarta');
        $currentMonth = $today->month;
        $currentDay = $today->day;
        $currentYear = $today->year;

        try {
            $employees = User::whereNotNull('join_date')
                ->whereMonth('join_date', $currentMonth)
                ->whereDay('join_date', $currentDay)
                ->with(['department', 'divisionRelation'])
                ->get();
        } catch (\Throwable $e) {
            $employees = User::whereNotNull('join_date')
                ->whereMonth('join_date', $currentMonth)
                ->whereDay('join_date', $currentDay)
                ->get();
        }

        if ($employees->isEmpty()) {
            return 0;
        }

        $existingMap = [];
        $existingRows = DB::connection('mysql_auth')
            ->table('notifications')
            ->where('notifiable_type', User::class)
            ->where('type', WorkAnniversaryNotification::class)
            ->select(['notifiable_id', 'data'])
            ->get();

        foreach ($existingRows as $row) {
            $decoded = is_string($row->data) ? json_decode($row->data, true) : (array) $row->data;
            if (!is_array($decoded)) {
                continue;
            }
            $empId = (int) ($decoded['employee_id'] ?? 0);
            $year = (int) ($decoded['celebration_year'] ?? 0);
            $yearsWorked = (int) ($decoded['years_worked'] ?? 0);
            if ($empId > 0 && $year === $currentYear && $yearsWorked > 0) {
                $existingMap[(int) $row->notifiable_id][$empId][$yearsWorked] = true;
            }
        }

        $dispatchedCount = 0;

        foreach ($employees as $employee) {
            $joinDate = Carbon::parse($employee->join_date);
            $yearsWorked = $currentYear - $joinDate->year;

            if ($yearsWorked < 1) {
                continue;
            }

            if (!empty($existingMap[(int) $employee->id][(int) $employee->id][$yearsWorked])) {
                continue;
            }

            $deptName = null;
            $divName = $employee->divisi ?: null;
            try {
                $deptName = $employee->department?->name ?? null;
                $divName = $employee->divisionRelation?->name ?? ($employee->divisi ?: null);
            } catch (\Throwable $e) {
            }

            $employee->notify(new WorkAnniversaryNotification(
                employeeId: (int) $employee->id,
                employeeName: $employee->name,
                yearsWorked: $yearsWorked,
                employeePhoto: $employee->profile_photo ?? null,
                employeeDepartment: $deptName,
                employeeDivision: $divName,
                joinDate: $joinDate->format('d M Y'),
                celebrationYear: $currentYear,
                greeting: "Selamat! Anda sudah bekerja di TSTH2 selama {$yearsWorked} tahun."
            ));

            $existingMap[(int) $employee->id][(int) $employee->id][$yearsWorked] = true;
            $dispatchedCount++;
        }

        return $dispatchedCount;
    }
}
