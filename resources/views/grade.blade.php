@extends('layout')
@section('title', 'Cijfers')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-medium">Cijfers</h1>
    <a href="{{ route('grades.create') }}"
       class="px-4 py-2 bg-gray-900 text-white text-sm rounded-lg hover:bg-gray-700">
        + Cijfer invoeren
    </a>
</div>

<form method="GET" class="flex gap-3 mb-6 flex-wrap">
    <select name="course_id" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-gray-400">
        <option value="">Alle vakken</option>
        @foreach($courses as $course)
            <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                {{ $course->name }}
            </option>
        @endforeach
    </select>
    <select name="class" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-gray-400">
        <option value="">Alle klassen</option>
        @foreach($classes as $class)
            <option value="{{ $class }}" {{ request('class') === $class ? 'selected' : '' }}>{{ $class }}</option>
        @endforeach
    </select>
    <button type="submit" class="px-4 py-2 border border-gray-200 text-sm rounded-lg hover:bg-gray-50">
        Filteren
    </button>
    @if(request('course_id') || request('class'))
        <a href="{{ route('grades.index') }}" class="px-4 py-2 text-sm text-gray-400 hover:text-gray-700 self-center">
            Wis filter
        </a>
    @endif
</form>

<div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr class="text-left text-xs text-gray-400">
                <th class="px-4 py-3 font-medium">Student</th>
                <th class="px-4 py-3 font-medium">Klas</th>
                <th class="px-4 py-3 font-medium">Vak</th>
                <th class="px-4 py-3 font-medium">Type</th>
                <th class="px-4 py-3 font-medium">Datum</th>
                <th class="px-4 py-3 font-medium">Cijfer</th>
                <th class="px-4 py-3 font-medium">Letter</th>
                <th class="px-4 py-3 font-medium"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($grades as $grade)
            <tr class="border-t border-gray-100 hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">
                    <a href="{{ route('students.show', $grade->student) }}" class="hover:underline">
                        {{ $grade->student->name }}
                    </a>
                </td>
                <td class="px-4 py-3 text-gray-400">{{ $grade->student->class }}</td>
                <td class="px-4 py-3">{{ $grade->course->name }}</td>
                <td class="px-4 py-3 text-gray-500 capitalize">{{ $grade->type }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $grade->date->format('d-m-Y') }}</td>
                <td class="px-4 py-3 font-medium
                    {{ $grade->score >= 7 ? 'text-green-700' : ($grade->score >= 5.5 ? 'text-amber-600' : 'text-red-600') }}">
                    {{ number_format($grade->score, 1) }}
                </td>
                <td class="px-4 py-3">
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                        {{ $grade->score >= 7 ? 'bg-green-50 text-green-700'
                        : ($grade->score >= 5.5 ? 'bg-amber-50 text-amber-600'
                        :                          'bg-red-50 text-red-600') }}">
                        {{ $grade->letter() }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <form method="POST" action="{{ route('grades.destroy', $grade) }}"
                          onsubmit="return confirm('Cijfer verwijderen?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-red-400 hover:text-red-600">
                            Verwijder
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-4 py-8 text-center text-gray-400 text-sm">
                    Geen cijfers gevonden.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $grades->links() }}</div>

@endsection