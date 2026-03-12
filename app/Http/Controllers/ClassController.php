<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $grade = $request->query('grade');

        $classes = SchoolClass::query()
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->when($grade, function ($query, $grade) {
                return $query->where('grade', $grade);
            })
            ->with(['waliKelas.user'])
            ->withCount('students')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.classes.index', compact('classes'));
    }

    public function show(SchoolClass $school_class)
    {
        $school_class->load(['waliKelas.user', 'students.user']);
        $students = $school_class->students->sortBy('user.name')->values();
        
        return view('admin.classes.show', [
            'schoolClass' => $school_class,
            'students'    => $students
        ]);
    }

    public function create()
    {
        $teachers = \App\Models\Teacher::with('user')->get();
        return view('admin.classes.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'grade' => 'required|string|max:50',
            'wali_kelas_id' => 'nullable|exists:teachers,id',
        ]);

        SchoolClass::create($request->all());

        return redirect()->route('admin.classes.index')->with('success', 'Kelas berhasil dibuat.');
    }

    public function edit(SchoolClass $school_class)
    {
        $teachers = \App\Models\Teacher::with('user')->get();
        return view('admin.classes.edit', [
            'class' => $school_class,
            'schoolClass' => $school_class,
            'teachers' => $teachers
        ]);
    }

    public function update(Request $request, SchoolClass $school_class)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'grade' => 'required|string|max:50',
            'wali_kelas_id' => 'nullable|exists:teachers,id',
        ]);

        $school_class->update($request->all());

        return redirect()->route('admin.classes.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(SchoolClass $school_class)
    {
        $school_class->delete();
        return redirect()->route('admin.classes.index')->with('success', 'Kelas berhasil dihapus.');
    }
}
