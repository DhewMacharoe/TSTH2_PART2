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
        if (!Schema::hasTable('notifications') || !Schema::connection('mysql_auth')->hasTable('users')) {
            return 0;
        }

        $today = Carbon::today();
        $currentMonth = $today->month;
        $currentDay = $today->day;
        $currentYear = $today->year;

        // Find users with birth_date matching today (month and day)
        $birthdayEmployees = User::whereNotNull('birth_date')
            ->whereMonth('birth_date', $currentMonth)
            ->whereDay('birth_date', $currentDay)
            ->with(['department', 'division'])
            ->get();

        if ($birthdayEmployees->isEmpty()) {
            return 0;
        }

        // Relevant recipients: Admin, Kepala Departemen, Kepala Divisi, Karyawan
        // (Includes role 'admin', 'web_admin', 'pimpinan', 'kepala_departemen', 'kepala_divisi', 'karyawan', 'employee')
        $recipients = User::all();

        $dispatchedCount = 0;

        foreach ($birthdayEmployees as $employee) {
            $deptName = $employee->department->name ?? null;
            $divName = $employee->division->name ?? null;
            $photo = $employee->profile_photo ?? null;
            $birthDateStr = $employee->birth_date ? Carbon::parse($employee->birth_date)->format('d M Y') : null;

            foreach ($recipients as $recipient) {
                // Check if notification already exists for this recipient, employee, and celebration year
                // We check JSON data in notifications table
                $alreadyNotified = DB::table('notifications')
                    ->where('notifiable_type', User::class)
                    ->where('notifiable_id', $recipient->id)
                    ->where('type', BirthdayNotification::class)
                    ->where(function ($query) use ($employee, $currentYear) {
                        $query->where('data', 'like', '%"employee_id":' . $employee->id . '%')
                              ->orWhere('data', 'like', '%"employee_id":"' . $employee->id . '"%');
                    })
                    ->where('data', 'like', '%"celebration_year":' . $currentYear . '%')
                    ->exists();

                if (!$alreadyNotified) {
                    $greeting = ($recipient->id === $employee->id)
                        ? "Selamat Ulang Tahun untuk Anda, {$employee->name}! Semoga senantiasa diberikan kesehatan, kebahagiaan, dan kesuksesan selalu."
                        : "Hari ini {$employee->name} sedang berulang tahun. Mari berikan ucapan dan doa terbaik!";

                    $recipient->notify(new BirthdayNotification(
                        employeeId: $employee->id,
                        employeeName: $employee->name,
                        employeePhoto: $photo,
                        employeeDepartment: $deptName,
                        employeeDivision: $divName,
                        birthDate: $birthDateStr,
                        greeting: $greeting,
                        celebrationYear: $currentYear
                    ));
                    $dispatchedCount++;
                }
            }
        }

        return $dispatchedCount;
    }
}
