<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Attendance;
use App\Models\Grade;

class Dashboard extends Controller
{
    public function index()
    {
        $students = Student::with(['attendances', 'grades'])->get();

        $stats = [
            'total_students'     => $students->count(),
            'avg_attendance'     => round($students->avg(fn($s) => $s->attendancePercentage()), 1),
            'avg_grade'          => round($students->avg(fn($s) => $s->averageGrade()), 1),
            'at_risk'            => $students->filter(fn($s) => $s->riskLevel() === 'high')->count(),
        ];

        $recentAttendance = Attendance::with(['student', 'course'])
            ->orderByDesc('date')
            ->limit(10)
            ->get();

        $courseAverages = Course::withCount('grades')
            ->get()
            ->map(fn($c) => [
                'name'    => $c->name,
                'average' => round(Grade::where('course_id', $c->id)->avg('score') ?? 0, 1),
            ]);

        return view('dashboard.index', compact('stats', 'students', 'recentAttendance', 'courseAverages'));
    }
}