@extends('layout')
@section('title', 'Dashboard')

@section('content')

<h1 class="text-xl font-medium mb-6">Dashboard</h1>

<div class="grid grid-cols-4 gap-4 mb-8">
    <div class="bg-white border border-gray-200 rounded-lg p-4">
        <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Studenten</div>
        <div class="text-2xl font-medium">{{ $stats['total_students'] }}</div>
    </div>
    <div class="bg-white border border-gray-200 rounded-lg p-4">
        <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Gem. aanwezigheid</div>
        <div class="text-2xl font-medium">{{ $stats['avg_attendance'] }}%</div>
    </div>
    <div class="bg-white border border-gray-200 rounded-lg p-4">
        <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Gem. cijfer</div>
        <div class="text-2xl font-medium">{{ $stats['avg_grade'] }}</div>
    </div>
    <div class="bg-white border border-gray-200 rounded-lg p-4">
        <div class="text-xs text-gray-400 uppercase tracking-wide mb-1">Risico-studenten</div>
        <div class="text-2xl font-medium text-red-500">{{ $stats['at_risk'] }}</div>
    </div>
</div>

<div class="grid grid-cols-2 gap-6 mb-6">

    <div class="bg-white border border-gray-200 rounded-lg p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-medium">Studenten</h2>
            <a href="{{ route('students.index') }}" class="text-xs text-gray-400 hover:text-gray-700">Alles bekijken →</a>
        </div>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-400 border-b border-gray-100">
                    <th class="pb-2 font-medium">Naam</th>
                    <th class="pb-2 font-medium">Klas</th>
                    <th class="pb-2 font-medium">Aanw.</th>
                    <th class="pb-2 font-medium">Gem.</th>
                    <th class="pb-2 font-medium">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students->take(6) as $student)
                @php $risk = $student->riskLevel(); @endphp
                <tr class="border-b border-gray-50">
                    <td class="py-2">
                        <a href="{{ route('students.show', $student) }}" class="hover:underline font-medium">
                            {{ $student->name }}
                        </a>
                    </td>
                    <td class="py-2 text-gray-400">{{ $student->class }}</td>
                    <td class="py-2">{{ $student->attendancePercentage() }}%</td>
                    <td class="py-2">{{ $student->averageGrade() }}</td>
                    <td class="py-2">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium
                            {{ $risk === 'high'   ? 'bg-red-50 text-red-600'
                            : ($risk === 'medium' ? 'bg-amber-50 text-amber-600'
                            :                       'bg-green-50 text-green-700') }}">
                            {{ $risk === 'high' ? 'Risico' : ($risk === 'medium' ? 'Let op' : 'Goed') }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-medium">Gemiddelde per vak</h2>
        </div>
        <div class="space-y-3">
            @foreach($courseAverages as $course)
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span>{{ $course['name'] }}</span>
                    <span class="font-medium">{{ $course['average'] }}</span>
                </div>
                <div class="h-1.5 bg-gray-100 rounded overflow-hidden">
                    <div class="h-full rounded transition-all
                        {{ $course['average'] >= 7 ? 'bg-green-400' : ($course['average'] >= 5.5 ? 'bg-amber-400' : 'bg-red-400') }}"
                         style="width: {{ ($course['average'] / 10) * 100 }}%">
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>

<div class="bg-white border border-gray-200 rounded-lg p-5">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-sm font-medium">Recente aanwezigheid</h2>
        <a href="{{ route('attendance.index') }}" class="text-xs text-gray-400 hover:text-gray-700">Alles bekijken →</a>
    </div>
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-xs text-gray-400 border-b border-gray-100">
                <th class="pb-2 font-medium">Student</th>
                <th class="pb-2 font-medium">Vak</th>
                <th class="pb-2 font-medium">Datum</th>
                <th class="pb-2 font-medium">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentAttendance as $record)
            <tr class="border-b border-gray-50">
                <td class="py-2">{{ $record->student->name }}</td>
                <td class="py-2 text-gray-500">{{ $record->course->name }}</td>
                <td class="py-2 text-gray-500">{{ $record->date->format('d-m-Y') }}</td>
                <td class="py-2">
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                        {{ $record->status === 'present' ? 'bg-green-50 text-green-700'
                        : ($record->status === 'late'    ? 'bg-amber-50 text-amber-600'
                        :                                  'bg-red-50 text-red-600') }}">
                        {{ $record->status === 'present' ? 'Aanwezig' : ($record->status === 'late' ? 'Te laat' : 'Afwezig') }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection