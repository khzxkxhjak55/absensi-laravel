<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;

class SiswaController extends Controller
{
    public function dashboard()
    {
        $student = Auth::user()->student;
        
        $stats = [
            'hadir' => 0,
            'terlambat' => 0,
            'izin' => 0,
        ];

        if ($student) {
            $stats['hadir'] = $student->attendanceDetails()
                ->where('status', 'hadir')
                ->whereMonth('created_at', now()->month)
                ->count();
                
            $stats['terlambat'] = $student->attendanceDetails()
                ->where('status', 'terlambat')
                ->whereMonth('created_at', now()->month)
                ->count();
                
            $stats['izin'] = $student->attendanceDetails()
                ->whereIn('status', ['izin', 'sakit'])
                ->whereMonth('created_at', now()->month)
                ->count();
        }

        return view('siswa.dashboard', compact('stats'));
    }

    public function history(Request $request)
    {
        $student = Auth::user()->student;
        if (!$student) {
            return redirect()->route('dashboard')->with('error', 'Student record not found. Please contact Admin.');
        }

        $subjectId = $request->query('subject_id');
        $status = $request->query('status');

        $history = $student->attendanceDetails()
            ->with('attendance.subject')
            ->when($subjectId, function ($query, $subjectId) {
                return $query->whereHas('attendance', function($q) use ($subjectId) {
                    $q->where('subject_id', $subjectId);
                });
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $subjects = \App\Models\Subject::whereHas('classes', function($q) use ($student) {
            $q->where('class_id', $student->class_id);
        })->get();

        return view('siswa.history', compact('history', 'subjects'));
    }

    public function scan()
    {
        return view('siswa.attendance.scan');
    }

    public function mark(Request $request, \App\Models\Attendance $attendance)
    {
        $student = Auth::user()->student;

        if (!$student) {
            return redirect()->route('siswa.dashboard')->with('error', 'Data siswa tidak ditemukan. Silakan hubungi Admin.');
        }

        // 1. GPS Heuristics & Geofence (Fast Fail before DB)
        $lat = $request->query('lat');
        $lng = $request->query('lng');
        $accuracy = $request->query('accuracy');
        $gpsTime = $request->query('gps_time'); // ms from JS
        
        $schoolLat = config('app.school_lat', -6.2088);
        $schoolLng = config('app.school_lng', 106.8456);
        $radius = config('app.school_radius', 100);

        // Security: Accuracy check
        if ($accuracy && $accuracy > 50) {
            $this->logAudit('SCAN_FAILED', $attendance, ['reason' => 'Low Accuracy', 'accuracy' => $accuracy]);
            return redirect()->route('siswa.dashboard')->with('error', 'Akurasi GPS terlalu rendah. Pastikan Anda berada di ruang terbuka.');
        }

        // Security: GPS Time vs Server Time (Idempotency / Anti-Spoof)
        if ($gpsTime) {
            $serverTimeMs = now()->getTimestampMs();
            $delta = abs($serverTimeMs - $gpsTime);
            if ($delta > 120000) { // 2 minutes
                $this->logAudit('SUSPICIOUS_ACTIVITY', $attendance, [
                    'reason' => 'GPS Time Anomaly',
                    'delta_ms' => $delta,
                    'gps_ms' => $gpsTime,
                    'server_ms' => $serverTimeMs
                ]);
                return redirect()->route('siswa.dashboard')->with('error', 'Waktu perangkat tidak sinkron atau terdeteksi manipulasi GPS.');
            }
        }

        if ($lat && $lng) {
            $distance = $this->calculateDistance($lat, $lng, $schoolLat, $schoolLng);
            if ($distance > $radius) {
                $this->logAudit('SCAN_FAILED', $attendance, ['reason' => 'Outside Geofence', 'distance' => $distance]);
                return redirect()->route('siswa.dashboard')->with('error', "Anda berada di luar radius sekolah ({$distance}m).");
            }
        }

        // 2. ATOMIC TRANSACTIONAL BLOCK
        try {
            return \Illuminate\Support\Facades\DB::transaction(function () use ($request, $attendance, $student, $lat, $lng) {
                // Pessimist Locking on Attendance to prevent state changes during scan
                $attendance = Attendance::where('id', $attendance->id)->lockForUpdate()->firstOrFail();

                if (!$request->hasValidSignature()) {
                    throw new \Exception('Link absensi tidak valid atau sudah kedaluwarsa.');
                }

                if ($request->token !== $attendance->qr_token || $attendance->qr_expires_at < now()) {
                    throw new \Exception('Token QR sudah tidak berlaku. Silakan scan ulang.');
                }

                if ($student->class_id !== $attendance->class_id) {
                    throw new \Exception('Maaf, Anda tidak terdaftar di kelas untuk sesi absensi ini.');
                }

                if ($attendance->status !== \App\Enums\AttendanceStatus::ACTIVE) {
                    throw new \Exception("Sesi absensi sedang " . $attendance->status->value . ".");
                }

                // CHECK EXISTING (IDEMPOTENCY / CRASH RECOVERY)
                $existing = $attendance->details()->where('student_id', $student->id)->first();
                if ($existing) {
                    // Scenario: Connection dropped after DB insert but before Redirect.
                    // This is "Recovered Success"
                    return redirect()->route('siswa.dashboard')->with('info', 'Anda sudah melakukan absensi untuk sesi ini sebelumnya.');
                }

                // 3. SECURE MARKING
                $now = now();
                $lateTime = $attendance->start_time ? 
                    $attendance->date->setTimeFrom($attendance->start_time)->addMinutes(15) : 
                    now()->setTime(7, 15, 0);
                    
                $status = $now->gt($lateTime) ? 'terlambat' : 'hadir';

                $attendance->details()->updateOrCreate(
                    ['student_id' => $student->id],
                    [
                        'status' => $status,
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                        'device_id' => $request->query('device_id'),
                        'latitude' => $lat,
                        'longitude' => $lng,
                    ]
                );

                $this->logAudit('SCAN_SUCCESS', $attendance, ['status' => $status]);

                $message = $status === 'terlambat' 
                    ? 'Absensi berhasil (Terlambat). Tetap semangat belajarnya!' 
                    : 'Absensi berhasil dilakukan! Selamat belajar.';

                return redirect()->route('siswa.dashboard')->with('success', $message);
            });
        } catch (\Exception $e) {
            $this->logAudit('SCAN_FAILED', $attendance, ['reason' => 'Transaction Exception', 'message' => $e->getMessage()]);
            return redirect()->route('siswa.dashboard')->with('error', $e->getMessage());
        }
    }

    private function logAudit($action, $attendance, $metadata = [])
    {
        \App\Models\AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => \App\Models\Attendance::class,
            'model_id' => $attendance->id,
            'new_values' => $metadata,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $theta = $lon1 - $lon2;
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $dist = acos($dist);
        $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;
        $meters = $miles * 1609.344; // Convert to meters

        return round($meters);
    }
}
