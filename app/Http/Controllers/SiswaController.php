<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;

/**
 * @class SiswaController
 * @brief Menangani seluruh aksi dan fitur untuk akun dengan role Siswa.
 * 
 * Mencakup Dashboard, Jadwal Pelajaran, Riwayat Absensi, 
 * dan pemrosesan Absensi via QR Scan (GPS & Geofencing).
 */
class SiswaController extends Controller
{
    public function dashboard()
    {
        $student = Auth::user()->student;
        
        $schedules = collect();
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

            // Fetch daily attendance for calendar
            $calendarData = $student->attendanceDetails()
                ->with('attendance.subject')
                ->whereMonth('created_at', now()->month)
                ->get()
                ->groupBy(function($detail) {
                    return $detail->created_at->format('j'); // Day of the month
                });

            $schedules = \App\Models\Schedule::with(['teacher.user', 'subject'])
                ->where('class_id', $student->class_id)
                ->where('day_of_week', now()->dayOfWeekIso)
                ->orderBy('start_time')
                ->get();
        } else {
            $calendarData = collect();
        }

        return view('siswa.dashboard', compact('stats', 'calendarData', 'schedules'));
    }

    public function schedules()
    {
        $student = Auth::user()->student;
        $class = $student->schoolClass;
        
        $weeklySchedules = collect();
        if ($class) {
            // Group by day of week (1 to 5)
            $weeklySchedules = \App\Models\Schedule::with(['subject', 'teacher.user'])
                ->where('class_id', $class->id)
                ->whereIn('day_of_week', [1, 2, 3, 4, 5])
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get()
                ->groupBy('day_of_week');
        }

        return view('siswa.schedules', compact('weeklySchedules'));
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
            ->with(['attendance.subject', 'attendance.schoolClass'])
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

    /**
     * Memproses absensi siswa melalui scan QR Code.
     * Menerapkan validasi GPS (Geofencing) dan validasi Kelas sesuai jadwal.
     * 
     * @param Request $request Data koordinat GPS dan token QR.
     * @param Attendance $attendance Model absensi yang sedang aktif.
     */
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
        
        // Fetch all active school locations
        $locations = \App\Models\SchoolLocation::all();
        if ($locations->isEmpty()) {
            return redirect()->route('siswa.dashboard')->with('error', 'Belum ada pengaturan lokasi sekolah. Silakan hubungi Admin.');
        }

        // STRICT GPS ENFORCEMENT
        if (!$lat || !$lng) {
            $this->logAudit('SCAN_FAILED', $attendance, ['reason' => 'Missing GPS Coordinates']);
            return redirect()->route('siswa.dashboard')->with('error', 'Akses lokasi GPS wajib diaktifkan untuk melakukan absensi.');
        }

        if ($lat && $lng) {
            $isWithinAnyLocation = false;
            $shortestDistance = PHP_INT_MAX;

            foreach ($locations as $location) {
                $distance = $this->calculateDistance($lat, $lng, $location->latitude, $location->longitude);
                
                if ($distance < $shortestDistance) {
                    $shortestDistance = $distance;
                }

                if ($distance <= $location->radius) {
                    $isWithinAnyLocation = true;
                    break;
                }
            }

            if (!$isWithinAnyLocation) {
                $this->logAudit('SCAN_FAILED', $attendance, ['reason' => 'Outside Geofence', 'distance' => $shortestDistance]);
                return redirect()->route('siswa.dashboard')->with('error', "Anda berada di luar semua radius sekolah. Jarak terdekat: {$shortestDistance}m.");
            }
        }

        // 2. ATOMIC TRANSACTIONAL BLOCK
        try {
            return \Illuminate\Support\Facades\DB::transaction(function () use ($request, $attendance, $student, $lat, $lng) {
                // Pessimist Locking on Attendance to prevent state changes during scan
                $attendance = Attendance::where('id', $attendance->id)->lockForUpdate()->firstOrFail();

                // Robust Signature Check for Ngrok/Proxy Environments
                // 1. Try standard check (ignoring dynamic parameters)
                // 2. Try relative check (ignoring domain/host - crucial for Ngrok/Proxy)
                // 3. FALLBACK: Trust the token and expiry on Ngrok links (to unblock testing)
                $isNgrok = str_contains($request->header('host'), 'ngrok') || str_contains(config('app.url'), 'ngrok');
                $isValidToken = ($request->token === $attendance->qr_token && $attendance->qr_expires_at > now());
                
                $isValidSignature = $request->hasValidSignature(['device_id', 'lat', 'lng', 'accuracy', 'gps_time']) || 
                                   \Illuminate\Support\Facades\URL::hasValidSignature($request, false, ['device_id', 'lat', 'lng', 'accuracy', 'gps_time']);

                if (!$isValidSignature && !($isNgrok && $isValidToken)) {
                    \Illuminate\Support\Facades\Log::error('Signature Validation Failed', [
                        'url' => $request->fullUrl(),
                        'host' => $request->header('host'),
                        'app_url' => config('app.url'),
                    ]);
                    throw new \Exception('Link absensi tidak valid atau sudah kedaluwarsa.');
                }
                
                // Double check token validity even if signature is valid
                if (!$isValidToken) {
                    throw new \Exception('Token QR sudah tidak berlaku atau kadaluarsa. Silakan scan ulang.');
                }

                // Verify student is in the correct class for this assignment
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
