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
        $teacher = Auth::user()->teacher;
        $schedules = collect();
        if ($teacher) {
            $schedules = \App\Models\Schedule::with(['schoolClass', 'subject'])
                ->where('teacher_id', $teacher->id)
                ->where('day_of_week', now()->dayOfWeekIso)
                ->orderBy('start_time')
                ->get();
        }
        return view('guru.dashboard', compact('schedules'));
    }

    public function history()
    {
        $teacher = Auth::user()->teacher;
        if (!$teacher) {
            return redirect()->route('dashboard')->with('error', 'Teacher record not found.');
        }

        $attendances = Attendance::with(['schoolClass', 'subject'])
            ->where('teacher_id', $teacher->id)
            ->withCount('details')
            ->latest()
            ->paginate(10);

        return view('guru.history', compact('attendances'));
    }

    public function showAttendanceDetail(Attendance $attendance)
    {
        // Verify ownership
        if ($attendance->teacher_id !== Auth::user()->teacher->id) {
            return redirect()->route('guru.history')->with('error', 'Unauthorized access.');
        }

        $attendance->load(['schoolClass', 'subject', 'details.student.user']);

        // Sort details alphabetically by student name
        $attendance->setRelation('details', $attendance->details->sortBy('student.user.name')->values());

        return view('guru.attendance.show', compact('attendance'));
    }

    public function classes()
    {
        $teacher = Auth::user()->teacher;
        if (!$teacher) {
            return redirect()->route('dashboard')->with('error', 'Teacher record not found. Please contact Admin.');
        }
        $classes = $teacher->classes()->distinct()->get();
        
        $schedules = \App\Models\Schedule::where('teacher_id', $teacher->id)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get()
            ->groupBy(function($schedule) {
                return $schedule->class_id . '-' . $schedule->subject_id;
            });
            
        return view('guru.classes.index', compact('classes', 'schedules'));
    }

    public function showClass(SchoolClass $schoolClass)
    {
        // Verify teacher actually teaches this class
        $teacher = Auth::user()->teacher;
        $teachesClass = $teacher->classes()->where('class_id', $schoolClass->id)->exists();
        
        if (!$teachesClass) {
            return redirect()->route('guru.classes.index')->with('error', 'Anda tidak mengajar di kelas ini.');
        }

        $students = $schoolClass->students()->with('user')->get()->sortBy('user.name')->values();
        
        return view('guru.classes.show', compact('schoolClass', 'students'));
    }

    public function createAttendance(SchoolClass $schoolClass, Subject $subject)
    {
        $teacher = Auth::user()->teacher;
        
        // Fetch students in this class
        $students = $schoolClass->students()->with('user')->get()->sortBy('user.name')->values();
        
        // Find existing attendance for today to identify those who already scanned QR/marked
        $attendance = Attendance::where('class_id', $schoolClass->id)
            ->where('subject_id', $subject->id)
            ->where('date', date('Y-m-d'))
            ->where('teacher_id', $teacher->id)
            ->first();
            
        $presentStudentIds = $attendance ? $attendance->details()->pluck('student_id')->toArray() : [];
        
        return view('guru.attendance.create', compact('schoolClass', 'subject', 'students', 'presentStudentIds'));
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

        // Use firstOrCreate to link manual entries to existing QR sessions if they exist
        // Note: school_classes is the table name, model is SchoolClass
        $attendance = Attendance::firstOrCreate([
            'teacher_id' => Auth::user()->teacher->id,
            'class_id' => $request->class_id,
            'subject_id' => $request->subject_id,
            'date' => $request->date,
        ]);

        foreach ($request->students as $studentId) {
            // Only update/create for students explicitly sent in 'students' array
            $attendance->details()->updateOrCreate(
                ['student_id' => $studentId],
                ['status' => $request->status[$studentId] ?? 'hadir']
            );
        }

        return redirect()->route('guru.classes.index')->with('success', 'Kehadiran manual berhasil disimpan.');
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
            now()->addMinutes(10), // Increased to 10 minutes for stability
            ['attendance' => $attendance->id, 'token' => $attendance->qr_token]
        );
        
        return view('guru.attendance.qr', compact('attendance', 'schoolClass', 'subject', 'signedUrl'));
    }

    public function rotateQrToken(Attendance $attendance)
    {
        // Verify ownership
        if ($attendance->teacher_id !== Auth::user()->teacher->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Generate new token and expiry (server-side invalidation)
        $newToken = \Illuminate\Support\Str::random(32);
        $newExpiry = now()->addMinutes(10); // Increased to 10 minutes

        // Update database immediately - this invalidates old token
        $attendance->update([
            'qr_token' => $newToken,
            'qr_expires_at' => $newExpiry,
        ]);

        // Generate new signed URL
        $url = \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'siswa.attendance.mark',
            $newExpiry,
            ['attendance' => $attendance->id, 'token' => $newToken]
        );

        return response()->json([
            'signed_url' => $url,
            'expires_at' => $newExpiry->toIso8601String(),
        ]);
    }

    private function generateNewToken(Attendance $attendance)
    {
        $newToken = \Illuminate\Support\Str::random(32);
        $newExpiry = now()->addMinutes(10); // Increased to 10 minutes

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
        }
    }
    public function export(Attendance $attendance)
    {
        // Verify ownership
        if ($attendance->teacher_id !== Auth::user()->teacher->id) {
            abort(403);
        }

        $attendance->load(['schoolClass', 'subject', 'details.student.user']);
        $details = $attendance->details->sortBy('student.user.name');

        $fileName = 'absensi-' . $attendance->schoolClass->name . '-' . $attendance->subject->name . '-' . $attendance->date->format('Y-m-d') . '.csv';
        
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($attendance, $details) {
            $file = fopen('php://output', 'w');
            
            // Metadata as requested by user
            fputcsv($file, ['Kelas']);
            fputcsv($file, [$attendance->schoolClass->name]);
            fputcsv($file, ['Tanggal']);
            fputcsv($file, [$attendance->date->format('d F Y')]);
            fputcsv($file, ['Total Hadir']);
            fputcsv($file, [$details->count() . ' Siswa']);
            fputcsv($file, []); // Empty line separator
            
            fputcsv($file, ['Daftar Kehadiran Siswa']);
            fputcsv($file, ['Sesi Selesai']);
            
            // Table Header
            fputcsv($file, ['Nama Siswa', 'NIS', 'Status', 'Waktu Scan', 'Perangkat']);

            foreach ($details as $detail) {
                fputcsv($file, [
                    $detail->student->user->name,
                    $detail->student->nis ?: ($detail->student->username ?: '-'),
                    strtoupper($detail->status),
                    $detail->created_at ? $detail->created_at->format('H:i:s') : '-',
                    $detail->user_agent ?: '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportHistory()
    {
        $teacher = Auth::user()->teacher;
        
        // Fetch all details for all attendances owned by this teacher
        $details = AttendanceDetail::whereHas('attendance', function($q) use($teacher) {
                $q->where('teacher_id', $teacher->id);
            })
            ->with(['student.user', 'attendance.schoolClass', 'attendance.subject'])
            ->join('attendances', 'attendance_details.attendance_id', '=', 'attendances.id')
            ->orderBy('attendances.date', 'desc')
            ->orderBy('attendances.created_at', 'desc')
            ->select('attendance_details.*') // Ensure we get detail fields
            ->get();

        $fileName = 'rekap-lengkap-presensi-' . $teacher->user->name . '-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        // Flat table structure for bulk export
        $columns = ['Tanggal', 'Kelas', 'Mata Pelajaran', 'Nama Siswa', 'NIS', 'Status', 'Waktu Scan', 'Perangkat'];

        $callback = function() use($details, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($details as $detail) {
                fputcsv($file, [
                    $detail->attendance->date->format('d/m/Y'),
                    $detail->attendance->schoolClass->name,
                    $detail->attendance->subject->name,
                    $detail->student->user->name,
                    $detail->student->nis ?: ($detail->student->username ?: '-'),
                    strtoupper($detail->status),
                    $detail->created_at ? $detail->created_at->format('H:i:s') : '-',
                    $detail->user_agent ?: '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

