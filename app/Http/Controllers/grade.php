<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class Grades extends Controller
{
    public function index(Request $request)
    {
        $query = Grade::with(['student', 'course'])->orderByDesc('date');

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        if ($request->filled('class')) {
            $query->whereHas('student', fn($q) => $q->where('class', $request->class));
        }

        $grades  = $query->paginate(30);
        $courses = Course::orderBy('name')->get();
        $classes = Student::distinct()->pluck('class')->sort();

        return view('grades.index', compact('grades', 'courses', 'classes'));
    }

    public function create()
    {
        $students = Student::orderBy('class')->orderBy('name')->get();
        $courses  = Course::orderBy('name')->get();

        return view('grades.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id'  => 'required|exists:courses,id',
            'score'      => 'required|numeric|min:1|max:10',
            'type'       => 'required|in:toets,proefwerk,opdracht',
            'date'       => 'required|date',
            'note'       => 'nullable|string|max:500',
        ]);

        Grade::create($validated);

        return redirect()->route('grades.index')->with('success', 'Cijfer opgeslagen.');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('grades.index')->with('success', 'Cijfer verwijderd.');
    }
}