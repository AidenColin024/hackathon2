<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class Students extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with(['attendances', 'grades']);

        if ($request->filled('class')) {
            $query->where('class', $request->class);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $students = $query->orderBy('name')->paginate(20);
        $classes  = Student::distinct()->pluck('class')->sort();

        return view('students.index', compact('students', 'classes'));
    }

    public function show(Student $student)
    {
        $student->load(['grades.course', 'attendances.course']);

        $gradesByCourse = $student->grades
            ->groupBy('course_id')
            ->map(fn($g) => [
                'course'  => $g->first()->course->name,
                'average' => round($g->avg('score'), 1),
                'grades'  => $g->sortByDesc('date'),
            ]);

        $attendanceByCourse = $student->attendances
            ->groupBy('course_id')
            ->map(fn($a) => [
                'course'     => $a->first()->course->name,
                'total'      => $a->count(),
                'present'    => $a->where('status', 'present')->count(),
                'absent'     => $a->where('status', 'absent')->count(),
                'late'       => $a->where('status', 'late')->count(),
                'percentage' => $a->count() > 0
                    ? round(($a->where('status', 'present')->count() / $a->count()) * 100, 1)
                    : 100,
            ]);

        return view('students.show', compact('student', 'gradesByCourse', 'attendanceByCourse'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'student_number' => 'required|string|unique:students',
            'email'          => 'required|email|unique:students',
            'class'          => 'required|string|max:10',
            'date_of_birth'  => 'nullable|date',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Student aangemaakt.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student verwijderd.');
    }
}