<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolClass;
use App\Models\Attendance;
use App\Models\Subject;
use App\Models\AttendanceDetail;
use Illuminate\Support\Facades\Auth;
use App\Services\AttendanceStateService;
use App\Enums\AttendanceStatus;

class GuruController extends Controller
{
    public function dashboard()
    {
        return view('guru.dashboard');
    }

    public function history()
    {
        $teacher = Auth::user()->teacher;
        if (!$teacher) {
            return redirect()->route('dashboard')->with('error', 'Teacher record not found.');
        }

        $attendances = Attendance::with(['schoolClass', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->latest()
            ->paginate(10);

        return view('guru.history', compact('attendances'));
    }

    public function classes()
    {
        $teacher = Auth::user()->teacher;
        if (!$teacher) {
            return redirect()->route('dashboard')->with('error', 'Teacher record not found. Please contact Admin.');
        }
        $classes = $teacher->classes()->distinct()->get();
        return view('guru.classes.index', compact('classes'));
    }

    public function createAttendance(SchoolClass $schoolClass, Subject $subject)
    {
        // Validation: Ensure teacher teaches this subject in this class
        return view('guru.attendance.create', compact('schoolClass', 'subject'));
    }

    public function storeAttendance(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'students' => 'required|array',
            'status' => 'required|array',
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
        ]);

        $attendance = Attendance::create([
            'teacher_id' => Auth::user()->teacher->id,
            'class_id' => $request->class_id,
            'subject_id' => $request->subject_id,
            'date' => $request->date,
        ]);

        foreach ($request->students as $studentId) {
            $status = $request->status[$studentId] ?? 'alpa'; // Default alpa if missing
            $attendance->details()->create([
                'student_id' => $studentId,
                'status' => $status,
            ]);
        }

        return redirect()->route('guru.classes.index')->with('success', 'Attendance recorded successfully.');
    }

    public function showQr(SchoolClass $schoolClass, Subject $subject)
    {
        $attendance = Attendance::firstOrCreate([
            'teacher_id' => Auth::user()->teacher->id,
            'class_id' => $schoolClass->id,
            'subject_id' => $subject->id,
            'date' => date('Y-m-d'),
        ]);

        if ($attendance->wasRecentlyCreated) {
            $attendance->refresh();
        }

        if (!$attendance->qr_token || $attendance->qr_expires_at < now()) {
            $this->generateNewToken($attendance);
        }
        
        $signedUrl = \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'siswa.attendance.mark',
            now()->addMinutes(2),
            ['attendance' => $attendance->id, 'token' => $attendance->qr_token]
        );
        
        return view('guru.attendance.qr', compact('attendance', 'schoolClass', 'subject', 'signedUrl'));
    }

    public function refreshQr(Attendance $attendance)
    {
        // Verify ownership
        if ($attendance->teacher_id !== Auth::user()->teacher->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Generate new token and expiry (server-side invalidation)
        $newToken = Str::random(32);
        $newExpiry = now()->addMinutes(2);

        // Update database immediately - this invalidates old token
        $attendance->update([
            'qr_token' => $newToken,
            'qr_expires_at' => $newExpiry,
        ]);

        // Generate new signed URL
        $url = URL::temporarySignedRoute(
            'siswa.attendance.mark',
            $newExpiry,
            ['attendance' => $attendance->id, 'token' => $newToken]
        );

        return response()->json([
            'qr_url' => $url,
            'expires_at' => $newExpiry->toIso8601String(),
        ]);
    }

    private function generateNewToken(Attendance $attendance)
    {
        $newToken = \Illuminate\Support\Str::random(32);
        $newExpiry = now()->addMinutes(2);

        $attendance->update([
            'qr_token' => $newToken,
            'qr_expires_at' => $newExpiry,
        ]);
    }

    /**
     * Start a session (DRAFT → ACTIVE)
     */
    public function startSession(Attendance $attendance)
    {
        try {
            $stateService = new AttendanceStateService();
            $stateService->start($attendance);

            return redirect()->back()->with('success', 'Sesi berhasil dimulai. QR aktif!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * End a session (ACTIVE → CLOSED)
     */
    public function endSession(Attendance $attendance)
    {
        try {
            $stateService = new AttendanceStateService();
            $stateService->close($attendance);

            return redirect()->back()->with('success', 'Sesi ditutup. Auto-alpha akan berjalan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Reopen a session (CLOSED → ACTIVE)
     */
    public function reopenSession(Request $request, Attendance $attendance)
    {
        $request->validate([
            'reason' => 'required|string|min:10',
        ]);

        try {
            $stateService = new AttendanceStateService();
            $stateService->reopen($attendance, $request->reason);

            return redirect()->back()->with('warning', 'Sesi dibuka kembali. Perhatian: ini dapat mempengaruhi integritas data.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

