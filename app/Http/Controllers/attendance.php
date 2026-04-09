<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class Attendance extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with(['student', 'course'])->orderByDesc('date');

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        if ($request->filled('class')) {
            $query->whereHas('student', fn($q) => $q->where('class', $request->class));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $records  = $query->paginate(30);
        $classes  = Student::distinct()->pluck('class')->sort();

        return view('attendance.index', compact('records', 'classes'));
    }

    public function create()
    {
        $students = Student::orderBy('class')->orderBy('name')->get();
        $courses  = Course::orderBy('name')->get();

        return view('attendance.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id'  => 'required|exists:courses,id',
            'date'       => 'required|date',
            'status'     => 'required|in:present,absent,late',
            'note'       => 'nullable|string|max:500',
        ]);

        Attendance::updateOrCreate(
            [
                'student_id' => $validated['student_id'],
                'course_id'  => $validated['course_id'],
                'date'       => $validated['date'],
            ],
            [
                'status' => $validated['status'],
                'note'   => $validated['note'] ?? null,
            ]
        );

        return redirect()->route('attendance.index')->with('success', 'Aanwezigheid opgeslagen.');
    }

    public function bulkStore(Request $request)
    {
        $validated = $request->validate([
            'course_id'    => 'required|exists:courses,id',
            'date'         => 'required|date',
            'attendance'   => 'required|array',
            'attendance.*' => 'in:present,absent,late',
        ]);

        foreach ($validated['attendance'] as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'course_id'  => $validated['course_id'],
                    'date'       => $validated['date'],
                ],
                ['status' => $status]
            );
        }

        return redirect()->route('attendance.index')->with('success', 'Klasregistratie opgeslagen.');
    }
}