<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class WorkAnniversaryNotification extends Notification
{
    use Queueable;

    public int $employeeId;
    public string $employeeName;
    public ?string $employeePhoto;
    public ?string $employeeDepartment;
    public ?string $employeeDivision;
    public ?string $joinDate;
    public int $yearsWorked;
    public int $celebrationYear;
    public string $greeting;

    public function __construct(
        int $employeeId,
        string $employeeName,
        int $yearsWorked,
        ?string $employeePhoto = null,
        ?string $employeeDepartment = null,
        ?string $employeeDivision = null,
        ?string $joinDate = null,
        ?int $celebrationYear = null,
        ?string $greeting = null
    ) {
        $this->employeeId = $employeeId;
        $this->employeeName = $employeeName;
        $this->yearsWorked = $yearsWorked;
        $this->employeePhoto = $employeePhoto;
        $this->employeeDepartment = $employeeDepartment;
        $this->employeeDivision = $employeeDivision;
        $this->joinDate = $joinDate;
        $this->celebrationYear = $celebrationYear ?? (int) date('Y');
        $this->greeting = $greeting ?? "Selamat! Anda sudah bekerja di TSTH2 selama {$yearsWorked} tahun.";
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'work_anniversary',
            'employee_id' => $this->employeeId,
            'employee_name' => $this->employeeName,
            'employee_photo' => $this->employeePhoto,
            'employee_department' => $this->employeeDepartment,
            'employee_division' => $this->employeeDivision,
            'join_date' => $this->joinDate,
            'years_worked' => $this->yearsWorked,
            'celebration_year' => $this->celebrationYear,
            'title' => "Masa Kerja {$this->yearsWorked} Tahun di TSTH2",
            'message' => $this->greeting,
        ];
    }
}
