@extends('layouts.app')
@section('title', 'Studenten')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-medium">Studenten</h1>
    <button onclick="document.getElementById('add-modal').classList.remove('hidden')"
            class="px-4 py-2 bg-gray-900 text-white text-sm rounded hover:bg-gray-700">
        + Student toevoegen
    </button>
</div>

<form method="GET" class="flex gap-3 mb-6">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Zoek op naam..."
           class="border border-gray-200 rounded px-3 py-2 text-sm w-64">
    <select name="class" class="border border-gray-200 rounded px-3 py-2 text-sm">
        <option value="">Alle klassen</option>
        @foreach($classes as $class)
            <option value="{{ $class }}" {{ request('class') === $class ? 'selected' : '' }}>{{ $class }}</option>
        @endforeach
    </select>
    <button type="submit" class="px-4 py-2 border border-gray-200 rounded text-sm hover:bg-gray-50">Filteren</button>
</form>

<div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr class="text-left text-gray-500">
                <th class="px-4 py-3">Student</th>
                <th class="px-4 py-3">Nummer</th>
                <th class="px-4 py-3">Klas</th>
                <th class="px-4 py-3">Aanwezigheid</th>
                <th class="px-4 py-3">Gem. cijfer</th>
                <th class="px-4 py-3">Risico</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
            <tr class="border-t border-gray-100 hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">{{ $student->name }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $student->student_number }}</td>
                <td class="px-4 py-3">{{ $student->class }}</td>
                <td class="px-4 py-3">{{ $student->attendancePercentage() }}%</td>
                <td class="px-4 py-3">{{ $student->averageGrade() }}</td>
                <td class="px-4 py-3">
                    @php $risk = $student->riskLevel(); @endphp
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                        {{ $risk === 'high' ? 'bg-red-50 text-red-700' : ($risk === 'medium' ? 'bg-amber-50 text-amber-700' : 'bg-green-50 text-green-700') }}">
                        {{ $risk === 'high' ? 'Hoog' : ($risk === 'medium' ? 'Let op' : 'Goed') }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <a href="{{ route('students.show', $student) }}" class="text-blue-600 hover:underline text-xs">Bekijk</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $students->links() }}</div>

{{-- Add modal --}}
<div id="add-modal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h2 class="text-base font-medium mb-4">Student toevoegen</h2>
        <form method="POST" action="{{ route('students.store') }}">
            @csrf
            <div class="space-y-3">
                <input type="text" name="name" placeholder="Naam" required class="w-full border border-gray-200 rounded px-3 py-2 text-sm">
                <input type="text" name="student_number" placeholder="Studentnummer" required class="w-full border border-gray-200 rounded px-3 py-2 text-sm">
                <input type="email" name="email" placeholder="E-mail" required class="w-full border border-gray-200 rounded px-3 py-2 text-sm">
                <input type="text" name="class" placeholder="Klas (bijv. 4A)" required class="w-full border border-gray-200 rounded px-3 py-2 text-sm">
                <input type="date" name="date_of_birth" class="w-full border border-gray-200 rounded px-3 py-2 text-sm">
            </div>
            <div class="flex gap-2 mt-4">
                <button type="submit" class="px-4 py-2 bg-gray-900 text-white text-sm rounded hover:bg-gray-700">Opslaan</button>
                <button type="button" onclick="document.getElementById('add-modal').classList.add('hidden')"
                        class="px-4 py-2 border border-gray-200 text-sm rounded hover:bg-gray-50">Annuleren</button>
            </div>
        </form>
    </div>
</div>
@endsection