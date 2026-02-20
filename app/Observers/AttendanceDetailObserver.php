<?php

namespace App\Observers;

use App\Models\AttendanceDetail;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AttendanceDetailObserver
{
    public function created(AttendanceDetail $attendanceDetail): void
    {
        $this->logAction('CREATED', $attendanceDetail);
    }

    public function updated(AttendanceDetail $attendanceDetail): void
    {
        $this->logAction('UPDATED', $attendanceDetail);
    }

    public function deleted(AttendanceDetail $attendanceDetail): void
    {
        $this->logAction('DELETED', $attendanceDetail);
    }

    private function logAction(string $action, AttendanceDetail $attendanceDetail): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'ATTENDANCE_DETAIL_' . $action,
            'model_type' => AttendanceDetail::class,
            'model_id' => $attendanceDetail->id,
            'old_values' => $action === 'UPDATED' ? $attendanceDetail->getOriginal() : null,
            'new_values' => $action !== 'DELETED' ? $attendanceDetail->toArray() : null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
