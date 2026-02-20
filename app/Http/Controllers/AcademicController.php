<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AcademicController extends Controller
{
    public function index(Request $request)
    {
        $teacherId = $request->query('teacher_id');
        $subjectId = $request->query('subject_id');
        $classId = $request->query('class_id');

        // Fetch all assignments with relationships
        $assignments = DB::table('teacher_subject_class')
            ->join('teachers', 'teacher_subject_class.teacher_id', '=', 'teachers.id')
            ->join('users', 'teachers.user_id', '=', 'users.id')
            ->join('subjects', 'teacher_subject_class.subject_id', '=', 'subjects.id')
            ->join('classes', 'teacher_subject_class.class_id', '=', 'classes.id')
            ->when($teacherId, function ($query, $teacherId) {
                return $query->where('teacher_subject_class.teacher_id', $teacherId);
            })
            ->when($subjectId, function ($query, $subjectId) {
                return $query->where('teacher_subject_class.subject_id', $subjectId);
            })
            ->when($classId, function ($query, $classId) {
                return $query->where('teacher_subject_class.class_id', $classId);
            })
            ->select(
                'teacher_subject_class.id',
                'users.name as teacher_name',
                'subjects.name as subject_name',
                'classes.name as class_name'
            )
            ->latest('teacher_subject_class.id')
            ->get();

        $teachers = Teacher::with('user')->get();
        $subjects = Subject::all();
        $classes = SchoolClass::all();

        return view('admin.academic.index', compact('assignments', 'teachers', 'subjects', 'classes'));
    }

    public function create()
    {
        $teachers = Teacher::with('user')->get();
        $classes = SchoolClass::all();
        $subjects = Subject::all();
        return view('admin.academic.create', compact('teachers', 'classes', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
        ]);

        // Prevent duplicate assignment
        $exists = DB::table('teacher_subject_class')
            ->where('teacher_id', $request->teacher_id)
            ->where('class_id', $request->class_id)
            ->where('subject_id', $request->subject_id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'This assignment already exists.');
        }

        DB::table('teacher_subject_class')->insert([
            'teacher_id' => $request->teacher_id,
            'class_id' => $request->class_id,
            'subject_id' => $request->subject_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.academic.index')->with('success', 'Teacher assigned successfully.');
    }

    public function destroy($id)
    {
        DB::table('teacher_subject_class')->where('id', $id)->delete();
        return redirect()->route('admin.academic.index')->with('success', 'Assignment removed successfully.');
    }
}
