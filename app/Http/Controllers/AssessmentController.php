<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\AssessmentCategory;
use App\Models\AssessmentDetail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * @class AssessmentController
 * @brief Menangani logika evaluasi sikap (Attitude Evaluation) untuk Admin, Guru, dan Siswa.
 * 
 * Modul ini mencakup manajemen kategori oleh Admin, input skor oleh Guru, 
 * dan visualisasi Radar Chart untuk Siswa.
 */
class AssessmentController extends Controller
{
    /**
     * ADMIN: Menampilkan halaman daftar kategori penilaian sikap.
     * 
     * @return \Illuminate\View\View
     */
    public function categories()
    {
        $categories = AssessmentCategory::all();
        return view('admin.assessments.categories', compact('categories'));
    }

    /**
     * ADMIN: Menyimpan kategori penilaian baru ke database.
     * 
     * @param Request $request Data kategori (nama, bobot).
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeCategory(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'bobot' => 'required|integer|min:1|max:10',
        ]);

        AssessmentCategory::create($request->all());

        return redirect()->back()->with('success', 'Kategori penilaian berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, AssessmentCategory $category)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'bobot' => 'required|integer|min:1|max:10',
        ]);

        $category->update($request->all());

        return redirect()->back()->with('success', 'Kategori penilaian berhasil diperbarui.');
    }

    public function destroyCategory(AssessmentCategory $category)
    {
        $category->delete();
        return redirect()->back()->with('success', 'Kategori penilaian berhasil dihapus.');
    }

    /**
     * GURU: Menampilkan daftar siswa untuk dinilai berdasarkan filter kelas.
     * Menerapkan pembatasan akses hanya untuk Wali Kelas.
     * 
     * @param Request $request Parameter filter (class_id, search).
     * @return \Illuminate\View\View
     */
    public function selectStudent(Request $request)
    {
        $user = Auth::user();
        $teacher = $user->teacher;

        if (!$teacher) {
            return redirect()->back()->with('error', 'Anda tidak terdaftar sebagai pengajar.');
        }

        // Search and Filter parameters
        $classId = $request->query('class_id');
        $searchClass = $request->query('search_class');
        $searchStudent = $request->query('search_student');

        // Get classes taught by this teacher with searching
        // Restricted to Wali Kelas only
        $classesQuery = \App\Models\SchoolClass::where('wali_kelas_id', $teacher->id);
        if ($searchClass) {
            $classesQuery->where('name', 'like', "%{$searchClass}%");
        }
        $classes = $classesQuery->get();

        // Get students with searching if a class is selected
        if ($classId) {
            $studentsQuery = User::where('role', 'siswa')
                ->whereHas('student', function($q) use ($classId) {
                    $q->where('class_id', $classId);
                })
                ->with(['student.schoolClass'])
                ->withExists(['assessments' => function($q) use ($user) {
                    $q->where('guru_id', $user->id)
                      ->whereMonth('tanggal', now()->month)
                      ->whereYear('tanggal', now()->year);
                }])
                ->with('assessments', function($q) use ($user) {
                    $q->where('guru_id', $user->id)
                      ->whereMonth('tanggal', now()->month)
                      ->whereYear('tanggal', now()->year);
                });

            if ($searchStudent) {
                $studentsQuery->where('name', 'like', "%{$searchStudent}%");
            }

            $students = $studentsQuery->get();
        } else {
            $students = collect();
        }

        return view('guru.assessments.index', compact('students', 'classes', 'classId', 'searchClass', 'searchStudent'));
    }

    public function create(User $siswa)
    {
        $teacher = Auth::user()->teacher;
        
        // Ensure the teacher is the Wali Kelas for this student
        if (!$teacher || $siswa->student->schoolClass->wali_kelas_id !== $teacher->id) {
            return redirect()->route('guru.assessments.index')->with('error', 'Akses Ditolak: Anda hanya dapat menilai siswa di kelas yang Anda wali-i.');
        }

        $categories = AssessmentCategory::all();
        if ($categories->isEmpty()) {
            return redirect()->back()->with('error', 'Belum ada kategori penilaian. Silakan hubungi Admin.');
        }
        return view('guru.assessments.create', compact('siswa', 'categories'));
    }

    public function edit(Assessment $assessment)
    {
        if ($assessment->guru_id !== Auth::id()) {
            abort(403);
        }

        $siswa = $assessment->siswa;
        $categories = AssessmentCategory::all();
        $details = $assessment->details->pluck('score', 'category_id');

        return view('guru.assessments.edit', compact('assessment', 'siswa', 'categories', 'details'));
    }

    public function update(Request $request, Assessment $assessment)
    {
        if ($assessment->guru_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'scores' => 'required|array',
            'scores.*' => 'required|integer|min:1|max:5',
            'general_notes' => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($request, $assessment) {
                $assessment->update([
                    'general_notes' => $request->general_notes,
                ]);

                foreach ($request->scores as $categoryId => $score) {
                    AssessmentDetail::updateOrCreate(
                        ['assessment_id' => $assessment->id, 'category_id' => $categoryId],
                        ['score' => $score]
                    );
                }
            });

            return redirect()->route('guru.assessments.index')->with('success', 'Penilaian berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui penilaian: ' . $e->getMessage());
        }
    }

    /**
     * GURU: Menyimpan penilaian sikap siswa (skor dan catatan).
     * Mendukung fitur "Simpan & Lanjut" ke siswa berikutnya.
     * 
     * @param Request $request Data penilaian (siswa_id, scores, notes, action).
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:users,id',
            'scores' => 'required|array',
            'scores.*' => 'required|integer|min:1|max:5',
            'general_notes' => 'nullable|string',
        ]);

        $siswa = User::findOrFail($request->siswa_id);
        $teacher = Auth::user()->teacher;
        
        // Ensure the teacher is the Wali Kelas for this student
        if (!$teacher || $siswa->student->schoolClass->wali_kelas_id !== $teacher->id) {
            return redirect()->route('guru.assessments.index')->with('error', 'Akses Ditolak: Anda hanya dapat menilai siswa di kelas yang Anda wali-i.');
        }

        try {
            DB::transaction(function () use ($request) {
                // Determine current period (e.g., "Maret 2026")
                $period = config('app.locale') == 'id' 
                    ? \Carbon\Carbon::now()->translatedFormat('F Y') 
                    : \Carbon\Carbon::now()->format('F Y');

                $assessment = Assessment::create([
                    'guru_id' => Auth::id(),
                    'siswa_id' => $request->siswa_id,
                    'tanggal' => now(),
                    'period' => $period,
                    'general_notes' => $request->general_notes,
                ]);

                foreach ($request->scores as $categoryId => $score) {
                    AssessmentDetail::create([
                        'assessment_id' => $assessment->id,
                        'category_id' => $categoryId,
                        'score' => $score,
                    ]);
                }
            });

            // Handle "Save & Next" logic
            if ($request->input('action') === 'save_and_next') {
                $teacher = Auth::user();
                // Find next student who hasn't been assessed this month
                // Find next student who hasn't been assessed this month and belongs to the same class
                $nextStudent = User::where('role', 'siswa')
                    ->whereHas('student', function ($query) use ($siswa) {
                        $query->where('class_id', $siswa->student->class_id);
                    })
                    ->whereDoesntHave('assessments', function($q) use ($teacher) {
                        $q->where('guru_id', $teacher->id)
                          ->whereMonth('tanggal', now()->month)
                          ->whereYear('tanggal', now()->year);
                    })->first();

                if ($nextStudent) {
                    return redirect()->route('guru.assessments.create', $nextStudent)
                        ->with('success', 'Penilaian disimpan. Melanjutkan ke siswa berikutnya: ' . $nextStudent->name);
                } else {
                    return redirect()->route('guru.assessments.index')
                        ->with('success', 'Penilaian disimpan. Semua siswa telah dinilai bulan ini!');
                }
            }

            return redirect()->route('guru.assessments.index')->with('success', 'Penilaian sikap berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan penilaian: ' . $e->getMessage());
        }
    }

    /**
     * SISWA: Report & Charts
     */
    /**
     * Display the assessment report for a student.
     * Can be viewed by the student themselves, or by Guru/Admin.
     * 
     * @param \App\Models\User|null $siswa
     * @return \Illuminate\View\View
     */
    public function report(User $siswa = null)
    {
        // If no user provided, assume current authenticated user (Siswa)
        $siswa = $siswa ?: Auth::user();
        
        // Ensure the person viewing has permission (Siswa can only see their own, Guru/Admin can see any)
        if (Auth::user()->role === 'siswa' && Auth::id() !== $siswa->id) {
            abort(403, 'Unauthorized action.');
        }

        // Get average score per category for the specified student
        $stats = AssessmentCategory::where('is_active', true)->with(['details' => function($q) use ($siswa) {
            $q->whereHas('assessment', function($aq) use ($siswa) {
                $aq->where('siswa_id', $siswa->id);
            });
        }])->get()->map(function($cat) {
            return [
                'name' => $cat->nama_kategori,
                'avg' => round($cat->details->avg('score') ?? 0, 1)
            ];
        });

        // Get assessment history (Feedbacks) for the specified student
        $history = Assessment::with(['guru', 'details'])
            ->where('siswa_id', $siswa->id)
            ->latest('tanggal')
            ->get();

        return view('siswa.assessments.report', compact('stats', 'history', 'siswa'));
    }

    /**
     * ADMIN: Recap of all student assessments
     */
    public function recap(Request $request)
    {
        $classId = $request->query('class_id');
        $classes = \App\Models\SchoolClass::all();

        $studentsQuery = User::where('role', 'siswa')
            ->with(['student.schoolClass', 'assessments.details'])
            ->with('assessments', function($q) {
                $q->latest('tanggal');
            });

        if ($classId) {
            $studentsQuery->whereHas('student', function($q) use ($classId) {
                $q->where('class_id', $classId);
            });
        }

        $students = $studentsQuery->paginate(20)->withQueryString();

        return view('admin.assessments.recap', compact('students', 'classes', 'classId'));
    }
}
