<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\AttendanceDetail;

class AdminController extends Controller
{
    public function dashboard()
    {
        $cacheKey = 'admin_dashboard_stats';
        $stats = \Illuminate\Support\Facades\Cache::remember($cacheKey, 600, function() {
            // Data for User Distribution Chart (Donut)
            $userCounts = User::selectRaw('role, count(*) as count')
                ->groupBy('role')
                ->pluck('count', 'role');
                
            $chartUserLabels = $userCounts->keys();
            $chartUserData = $userCounts->values();

            // Data for Attendance Bar Chart - Last 7 Days
            $dates = collect();
            for ($i = 6; $i >= 0; $i--) {
                $dates->push(now()->subDays($i)->format('Y-m-d'));
            }

            $presentCounts = AttendanceDetail::where('attendance_details.status', 'hadir')
                ->whereHas('attendance', function($q) {
                    $q->where('date', '>=', now()->subDays(6));
                })
                ->join('attendances', 'attendance_details.attendance_id', '=', 'attendances.id')
                ->selectRaw('DATE(attendances.date) as date, count(*) as count')
                ->groupBy('date')
                ->pluck('count', 'date');

            $lateCounts = AttendanceDetail::where('attendance_details.status', 'terlambat')
                ->whereHas('attendance', function($q) {
                    $q->where('date', '>=', now()->subDays(6));
                })
                ->join('attendances', 'attendance_details.attendance_id', '=', 'attendances.id')
                ->selectRaw('DATE(attendances.date) as date, count(*) as count')
                ->groupBy('date')
                ->pluck('count', 'date');

            $chartAttendanceLabels = $dates->map(function ($date) {
                return \Carbon\Carbon::parse($date)->format('d M');
            });

            $chartHadirData = $dates->map(function ($date) use ($presentCounts) {
                return $presentCounts->get($date, 0);
            });

            $chartTerlambatData = $dates->map(function ($date) use ($lateCounts) {
                return $lateCounts->get($date, 0);
            });

            $totalStudents = Student::count();
            $totalTeachers = Teacher::count();
            $totalClasses = SchoolClass::count();
            $totalSubjects = Subject::count();
            $totalUsers = User::count();
            $todaySessions = \App\Models\Attendance::where('date', date('Y-m-d'))->count();
            
            $recentActivities = AttendanceDetail::with(['attendance.subject', 'student.user'])
                ->latest()
                ->take(5)
                ->get();

            return compact(
                'chartUserLabels', 
                'chartUserData', 
                'chartAttendanceLabels', 
                'chartHadirData', 
                'chartTerlambatData',
                'totalStudents',
                'totalTeachers',
                'totalClasses',
                'totalSubjects',
                'totalUsers',
                'todaySessions',
                'recentActivities'
            );
        });

        return view('admin.dashboard', $stats);
    }

    public function users(Request $request)
    {
        $search = $request->query('search');
        $role = $request->query('role');

        $users = User::query()
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($role, function ($query, $role) {
                return $query->where('role', $role);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $classes = SchoolClass::all();
        return view('admin.users.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,guru,siswa',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => $request->role,
        ]);

        if ($request->role === 'guru') {
            $request->validate(['nip' => 'required|string|unique:teachers']);
            Teacher::create([
                'user_id' => $user->id,
                'nip' => $request->nip,
            ]);
        } elseif ($request->role === 'siswa') {
            $request->validate([
                'nis' => 'required|string|unique:students',
                'class_id' => 'required|exists:classes,id',
            ]);
            Student::create([
                'user_id' => $user->id,
                'nis' => $request->nis,
                'class_id' => $request->class_id,
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dibuat.');
    }

    public function edit(User $user)
    {
        $classes = SchoolClass::all();
        return view('admin.users.edit', compact('user', 'classes'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            // Password is optional on update
            'password' => 'nullable|string|min:8',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $userData['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $user->update($userData);

        // Update related models if fields stick
        if ($user->role === 'guru') {
            $request->validate(['nip' => 'required|string|unique:teachers,nip,' . ($user->teacher->id ?? 0)]);
            if ($user->teacher) {
                $user->teacher->update(['nip' => $request->nip]);
            } else {
                 Teacher::create(['user_id' => $user->id, 'nip' => $request->nip]);
            }
        } elseif ($user->role === 'siswa') {
            $request->validate([
                'nis' => 'required|string|unique:students,nis,' . ($user->student->id ?? 0),
                'class_id' => 'required|exists:classes,id',
            ]);
            if ($user->student) {
                $user->student->update([
                    'nis' => $request->nis,
                    'class_id' => $request->class_id,
                ]);
            } else {
                Student::create([
                    'user_id' => $user->id,
                    'nis' => $request->nis,
                    'class_id' => $request->class_id,
                ]);
            }
        }

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    public function report(Request $request)
    {
        $search = $request->query('search');
        $classId = $request->query('class_id');
        $subjectId = $request->query('subject_id');
        $status = $request->query('status');
        $semester = $request->query('semester');

        // Fetch attendance details with relationships, paginated
        $attendanceDetails = AttendanceDetail::with(['student.user', 'attendance.subject', 'attendance.schoolClass'])
            ->when($search, function ($query, $search) {
                return $query->whereHas('student.user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->when($classId, function ($query, $classId) {
                return $query->whereHas('attendance', function($q) use ($classId) {
                    $q->where('class_id', $classId);
                });
            })
            ->when($subjectId, function ($query, $subjectId) {
                return $query->whereHas('attendance', function($q) use ($subjectId) {
                    $q->where('subject_id', $subjectId);
                });
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($semester, function ($query, $semester) {
                if ($semester == 1) {
                    return $query->whereBetween('created_at', [now()->startOfYear(), now()->startOfYear()->addMonths(6)]);
                } else {
                    return $query->whereBetween('created_at', [now()->startOfYear()->addMonths(6), now()->endOfYear()]);
                }
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $classes = SchoolClass::all();
        $subjects = Subject::all();

        // Calculate class rekap if class_id is selected
        $classSummary = null;
        if ($classId) {
            $studentsInClass = Student::where('class_id', $classId)->get();
            $summaryData = [];

            foreach ($studentsInClass as $student) {
                $totalSessions = \App\Models\Attendance::where('class_id', $classId)->count();
                $presentCount = $student->attendanceDetails()
                    ->whereIn('status', ['hadir', 'terlambat'])
                    ->when($semester, function ($query, $semester) {
                        if ($semester == 1) {
                            return $query->whereBetween('created_at', [now()->startOfYear(), now()->startOfYear()->addMonths(6)]);
                        } else {
                            return $query->whereBetween('created_at', [now()->startOfYear()->addMonths(6), now()->endOfYear()]);
                        }
                    })
                    ->count();

                $percentage = $totalSessions > 0 ? ($presentCount / $totalSessions) * 100 : 0;
                $classification = $this->getClassification($percentage);

                $summaryData[] = [
                    'student' => $student->user->name,
                    'percentage' => round($percentage, 1),
                    'classification' => $classification,
                    'at_risk' => $percentage < 80,
                ];
            }
            $classSummary = collect($summaryData);
        }

        return view('admin.attendance.report', compact('attendanceDetails', 'classes', 'subjects', 'classSummary'));
    }

    private function getClassification($percentage)
    {
        if ($percentage >= 95) return 'Excellent';
        if ($percentage >= 80) return 'Good';
        if ($percentage >= 60) return 'Risk';
        return 'Critical';
    }

    public function exportReport(Request $request)
    {
        $search = $request->query('search');
        $classId = $request->query('class_id');
        $subjectId = $request->query('subject_id');
        $status = $request->query('status');

        $fileName = 'rekap-absensi-' . now()->format('Y-m-d') . '.csv';
        $details = AttendanceDetail::with(['student.user', 'attendance.subject', 'attendance.schoolClass'])
            ->when($search, function ($query, $search) {
                return $query->whereHas('student.user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->when($classId, function ($query, $classId) {
                return $query->whereHas('attendance', function($q) use ($classId) {
                    $q->where('class_id', $classId);
                });
            })
            ->when($subjectId, function ($query, $subjectId) {
                return $query->whereHas('attendance', function($q) use ($subjectId) {
                    $q->where('subject_id', $subjectId);
                });
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->latest()
            ->get();

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Nama Siswa', 'Kelas', 'Mata Pelajaran', 'Status', 'Tanggal', 'Waktu SCAN'];

        $callback = function() use($details, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($details as $detail) {
                fputcsv($file, [
                    $detail->student->user->name,
                    $detail->attendance->schoolClass->name,
                    $detail->attendance->subject->name,
                    ucfirst($detail->status),
                    $detail->attendance->date->format('d/m/Y'),
                    $detail->created_at->format('H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
