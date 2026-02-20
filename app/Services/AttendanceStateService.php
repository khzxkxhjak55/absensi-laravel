<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\AuditLog;
use App\Enums\AttendanceStatus;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AttendanceStateService
{
    /**
     * Start a session (DRAFT → ACTIVE)
     */
    public function start(Attendance $attendance): bool
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($attendance) {
            $attendance = Attendance::where('id', $attendance->id)->lockForUpdate()->firstOrFail();

            if ($attendance->status !== AttendanceStatus::DRAFT) {
                throw new \Exception("Cannot start session. Current status: " . $attendance->status->value);
            }

            // Generate QR token
            $token = Str::random(32);
            $expiry = now()->addMinutes(2);

            $attendance->update([
                'status' => AttendanceStatus::ACTIVE,
                'start_time' => now(),
                'qr_token' => $token,
                'qr_expires_at' => $expiry,
            ]);

            $this->logStateChange($attendance, AttendanceStatus::DRAFT, AttendanceStatus::ACTIVE, [
                'action' => 'Session started',
                'qr_generated' => true,
            ]);

            return true;
        });
    }

    /**
     * End a session (ACTIVE → CLOSED)
     */
    public function close(Attendance $attendance): bool
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($attendance) {
            $attendance = Attendance::where('id', $attendance->id)->lockForUpdate()->firstOrFail();

            if ($attendance->status !== AttendanceStatus::ACTIVE) {
                throw new \Exception("Cannot close session. Current status: {$attendance->status->value}");
            }

            // Auto-alpha: Mark students who didn't scan as 'alpa'
            $allStudentIds = $attendance->schoolClass->students()->pluck('id');
            $scannedStudentIds = $attendance->details()->pluck('student_id');
            $missingStudentIds = $allStudentIds->diff($scannedStudentIds);

            foreach ($missingStudentIds as $studentId) {
                $attendance->details()->create([
                    'student_id' => $studentId,
                    'status' => 'alpa',
                ]);
            }

            $attendance->update([
                'status' => AttendanceStatus::CLOSED->value,
                'end_time' => now(),
                'closed_at' => now(),
            ]);

            $this->logStateChange($attendance, AttendanceStatus::ACTIVE, AttendanceStatus::CLOSED, [
                'action' => 'Session closed',
                'total_attendance' => $attendance->details()->count(),
                'auto_alpha_applied' => $missingStudentIds->count(),
            ]);

            return true;
        });
    }

    /**
     * Reopen a session (CLOSED → ACTIVE)
     * Only allowed for teachers, requires justification
     */
    public function reopen(Attendance $attendance, string $reason): bool
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($attendance, $reason) {
            $attendance = Attendance::where('id', $attendance->id)->lockForUpdate()->firstOrFail();

            if ($attendance->status !== AttendanceStatus::CLOSED) {
                throw new \Exception("Cannot reopen session. Current status: {$attendance->status->value}");
            }

            // Verify ownership
            if ($attendance->teacher_id !== Auth::user()->teacher?->id) {
                throw new \Exception("Unauthorized: Only the session owner can reopen");
            }

            // Generate new QR token
            $token = Str::random(32);
            $expiry = now()->addMinutes(2);

            $attendance->update([
                'status' => AttendanceStatus::ACTIVE->value,
                'closed_at' => null,
                'qr_token' => $token,
                'qr_expires_at' => $expiry,
            ]);

            $this->logStateChange($attendance, AttendanceStatus::CLOSED, AttendanceStatus::ACTIVE, [
                'action' => 'Session reopened',
                'reason' => $reason,
                'warning' => 'Data integrity risk - session was reopened after closure',
            ]);

            return true;
        });
    }

    /**
     * Lock a session (CLOSED → LOCKED)
     * Only admin can lock. Once locked, data is immutable.
     */
    public function lock(Attendance $attendance): bool
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($attendance) {
            $attendance = Attendance::where('id', $attendance->id)->lockForUpdate()->firstOrFail();

            if ($attendance->status !== AttendanceStatus::CLOSED) {
                throw new \Exception("Cannot lock session. Must be CLOSED first. Current: {$attendance->status->value}");
            }

            // Verify admin role
            if (!Auth::user()->isAdmin()) {
                throw new \Exception("Unauthorized: Only admin can lock sessions");
            }

            $attendance->update([
                'status' => AttendanceStatus::LOCKED->value,
                'locked_by' => Auth::id(),
            ]);

            $this->logStateChange($attendance, AttendanceStatus::CLOSED, AttendanceStatus::LOCKED, [
                'action' => 'Session locked',
                'locked_by' => Auth::user()->name,
                'note' => 'Data is now immutable',
            ]);

            return true;
        });
    }

    /**
     * Unlock a session (LOCKED → CLOSED)
     * Emergency use only, heavily audited
     */
    public function unlock(Attendance $attendance, string $justification): bool
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($attendance, $justification) {
            $attendance = Attendance::where('id', $attendance->id)->lockForUpdate()->firstOrFail();

            if ($attendance->status !== AttendanceStatus::LOCKED) {
                throw new \Exception("Cannot unlock session. Current status: {$attendance->status->value}");
            }

            // Verify admin role
            if (!Auth::user()->isAdmin()) {
                throw new \Exception("Unauthorized: Only admin can unlock sessions");
            }

            $attendance->update([
                'status' => AttendanceStatus::CLOSED->value,
                'locked_by' => null,
            ]);

            $this->logStateChange($attendance, AttendanceStatus::LOCKED, AttendanceStatus::CLOSED, [
                'action' => 'Session unlocked (EMERGENCY)',
                'unlocked_by' => Auth::user()->name,
                'justification' => $justification,
                'severity' => 'HIGH',
            ]);

            return true;
        });
    }

    /**
     * Log state transitions to audit log
     */
    private function logStateChange(
        Attendance $attendance,
        AttendanceStatus $from,
        AttendanceStatus $to,
        array $metadata = []
    ): void {
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'STATE_TRANSITION',
            'model_type' => Attendance::class,
            'model_id' => $attendance->id,
            'old_values' => ['status' => $from->value],
            'new_values' => array_merge(['status' => $to->value], $metadata),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
