<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\BirthdayNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BirthdayNotificationService
{
    /**
     * Check for any employees having birthdays today and dispatch notifications
     * to all relevant users (Admin, Kepala Departemen, Kepala Divisi, Karyawan).
     *
     * Ensures idempotency: notifications are not duplicated on the same day/year.
     */
    public static function checkAndDispatchTodayBirthdays(): int
    {
        if (!Schema::connection('mysql_auth')->hasTable('users')) {
            return 0;
        }

        if (DB::connection('mysql_auth')->transactionLevel() === 0 && !Schema::connection('mysql_auth')->hasTable('notifications')) {
            Schema::connection('mysql_auth')->create('notifications', function ($table) {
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

        // Find users with birth_date matching today (month and day)
        try {
            $birthdayEmployees = User::whereNotNull('birth_date')
                ->whereMonth('birth_date', $currentMonth)
                ->whereDay('birth_date', $currentDay)
                ->with(['department', 'divisionRelation'])
                ->get();
        } catch (\Throwable $e) {
            $birthdayEmployees = User::whereNotNull('birth_date')
                ->whereMonth('birth_date', $currentMonth)
                ->whereDay('birth_date', $currentDay)
                ->get();
        }

        if ($birthdayEmployees->isEmpty()) {
            return 0;
        }

        // Relevant recipients: Admin, Kepala Departemen, Kepala Divisi, Karyawan
        $recipients = User::all();
        if ($recipients->isEmpty()) {
            return 0;
        }

        // Load existing birthday notifications for current year once (avoids substring LIKE collisions e.g. id 1 vs 10)
        $existingMap = [];
        $existingRows = DB::connection('mysql_auth')
            ->table('notifications')
            ->where('notifiable_type', User::class)
            ->where('type', BirthdayNotification::class)
            ->select(['notifiable_id', 'data'])
            ->get();

        foreach ($existingRows as $row) {
            $decoded = is_string($row->data) ? json_decode($row->data, true) : (array) $row->data;
            if (!is_array($decoded)) {
                continue;
            }
            $empId = (int) ($decoded['employee_id'] ?? 0);
            $year = (int) ($decoded['celebration_year'] ?? 0);
            if ($empId > 0 && $year === $currentYear) {
                $existingMap[(int) $row->notifiable_id][$empId] = true;
            }
        }

        $dispatchedCount = 0;

        foreach ($birthdayEmployees as $employee) {
            $deptName = null;
            $divName = $employee->divisi ?: null;
            try {
                $deptName = $employee->department?->name ?? null;
                $divName = $employee->divisionRelation?->name ?? ($employee->divisi ?: null);
            } catch (\Throwable $e) {
            }

            $photo = $employee->profile_photo ?? null;
            $birthDateStr = $employee->birth_date ? Carbon::parse($employee->birth_date)->format('d M Y') : null;

            foreach ($recipients as $recipient) {
                if (!empty($existingMap[(int) $recipient->id][(int) $employee->id])) {
                    continue;
                }

                $greeting = ((int) $recipient->id === (int) $employee->id)
                    ? "Selamat Ulang Tahun untuk Anda, {$employee->name}! Semoga senantiasa diberikan kesehatan, kebahagiaan, dan kesuksesan selalu."
                    : "Hari ini {$employee->name} sedang berulang tahun. Mari berikan ucapan dan doa terbaik!";

                $recipient->notify(new BirthdayNotification(
                    employeeId: (int) $employee->id,
                    employeeName: $employee->name,
                    employeePhoto: $photo,
                    employeeDepartment: $deptName,
                    employeeDivision: $divName,
                    birthDate: $birthDateStr,
                    greeting: $greeting,
                    celebrationYear: $currentYear
                ));
                $existingMap[(int) $recipient->id][(int) $employee->id] = true;
                $dispatchedCount++;
            }
        }

        return $dispatchedCount;
    }
}
