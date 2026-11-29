<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BirthdayNotification extends Notification
{
    use Queueable;

    public $employeeId;
    public $employeeName;
    public $employeePhoto;
    public $employeeDepartment;
    public $employeeDivision;
    public $birthDate;
    public $greeting;
    public $celebrationYear;

    public function __construct(
        int $employeeId,
        string $employeeName,
        ?string $employeePhoto = null,
        ?string $employeeDepartment = null,
        ?string $employeeDivision = null,
        ?string $birthDate = null,
        ?string $greeting = null,
        ?int $celebrationYear = null
    ) {
        $this->employeeId = $employeeId;
        $this->employeeName = $employeeName;
        $this->employeePhoto = $employeePhoto;
        $this->employeeDepartment = $employeeDepartment;
        $this->employeeDivision = $employeeDivision;
        $this->birthDate = $birthDate;
        $this->celebrationYear = $celebrationYear ?? (int)date('Y');
        $this->greeting = $greeting ?? "Selamat Ulang Tahun, {$employeeName}! Semoga senantiasa diberikan kesehatan, kebahagiaan, serta kesuksesan dalam berkarya.";
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'birthday',
            'employee_id' => $this->employeeId,
            'employee_name' => $this->employeeName,
            'employee_photo' => $this->employeePhoto,
            'employee_department' => $this->employeeDepartment,
            'employee_division' => $this->employeeDivision,
            'birth_date' => $this->birthDate,
            'celebration_year' => $this->celebrationYear,
            'title' => "Ulang Tahun {$this->employeeName}",
            'message' => $this->greeting,
        ];
    }
}
