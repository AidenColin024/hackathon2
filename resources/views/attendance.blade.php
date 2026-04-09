@extends('layout')
@section('title', 'Aanwezigheid')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-medium">Aanwezigheid</h1>
    <a href="{{ route('attendance.create') }}"
       class="px-4 py-2 bg-gray-900 text-white text-sm rounded-lg hover:bg-gray-700">
        + Registreren
    </a>
</div>

<form method="GET" class="flex gap-3 mb-6 flex-wrap">
    <input type="date" name="date" value="{{ request('date') }}"
           class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-gray-400">
    <select name="class" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-gray-400">
        <option value="">Alle klassen</option>
        @foreach($classes as $class)
            <option value="{{ $class }}" {{ request('class') === $class ? 'selected' : '' }}>{{ $class }}</option>
        @endforeach
    </select>
    <select name="status" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-gray-400">
        <option value="">Alle statussen</option>
        <option value="present" {{ request('status') === 'present' ? 'selected' : '' }}>Aanwezig</option>
        <option value="absent"  {{ request('status') === 'absent'  ? 'selected' : '' }}>Afwezig</option>
        <option value="late"    {{ request('status') === 'late'    ? 'selected' : '' }}>Te laat</option>
    </select>
    <button type="submit" class="px-4 py-2 border border-gray-200 text-sm rounded-lg hover:bg-gray-50">
        Filteren
    </button>
    @if(request('date') || request('class') || request('status'))
        <a href="{{ route('attendance.index') }}" class="px-4 py-2 text-sm text-gray-400 hover:text-gray-700 self-center">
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
                <th class="px-4 py-3 font-medium">Datum</th>
                <th class="px-4 py-3 font-medium">Status</th>
                <th class="px-4 py-3 font-medium">Notitie</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $record)
            <tr class="border-t border-gray-100 hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">
                    <a href="{{ route('students.show', $record->student) }}" class="hover:underline">
                        {{ $record->student->name }}
                    </a>
                </td>
                <td class="px-4 py-3 text-gray-400">{{ $record->student->class }}</td>
                <td class="px-4 py-3">{{ $record->course->name }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $record->date->format('d-m-Y') }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                        {{ $record->status === 'present' ? 'bg-green-50 text-green-700'
                        : ($record->status === 'late'    ? 'bg-amber-50 text-amber-600'
                        :                                  'bg-red-50 text-red-600') }}">
                        {{ $record->status === 'present' ? 'Aanwezig' : ($record->status === 'late' ? 'Te laat' : 'Afwezig') }}
                    </span>
                </td>
                <td class="px-4 py-3 text-gray-400 text-xs">{{ $record->note ?? '–' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-400 text-sm">
                    Geen aanwezigheidsrecords gevonden.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $records->links() }}</div>

@endsection