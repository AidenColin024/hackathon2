@extends('layout')
@section('title', 'Studenten')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-medium">Studenten</h1>
    <button onclick="document.getElementById('modal-add').classList.remove('hidden')"
            class="px-4 py-2 bg-gray-900 text-white text-sm rounded-lg hover:bg-gray-700">
        + Student toevoegen
    </button>
</div>

<form method="GET" class="flex gap-3 mb-6">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Zoek op naam..."
           class="border border-gray-200 rounded-lg px-3 py-2 text-sm w-60 focus:outline-none focus:border-gray-400">
    <select name="class" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-gray-400">
        <option value="">Alle klassen</option>
        @foreach($classes as $class)
            <option value="{{ $class }}" {{ request('class') === $class ? 'selected' : '' }}>{{ $class }}</option>
        @endforeach
    </select>
    <button type="submit" class="px-4 py-2 border border-gray-200 text-sm rounded-lg hover:bg-gray-50">
        Filteren
    </button>
    @if(request('search') || request('class'))
        <a href="{{ route('students.index') }}" class="px-4 py-2 text-sm text-gray-400 hover:text-gray-700 self-center">
            Wis filter
        </a>
    @endif
</form>

<div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr class="text-left text-xs text-gray-400">
                <th class="px-4 py-3 font-medium">Student</th>
                <th class="px-4 py-3 font-medium">Nummer</th>
                <th class="px-4 py-3 font-medium">Klas</th>
                <th class="px-4 py-3 font-medium">E-mail</th>
                <th class="px-4 py-3 font-medium">Aanwezigheid</th>
                <th class="px-4 py-3 font-medium">Gem. cijfer</th>
                <th class="px-4 py-3 font-medium">Status</th>
                <th class="px-4 py-3 font-medium"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
            @php $risk = $student->riskLevel(); @endphp
            <tr class="border-t border-gray-100 hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">{{ $student->name }}</td>
                <td class="px-4 py-3 text-gray-400">{{ $student->student_number }}</td>
                <td class="px-4 py-3">{{ $student->class }}</td>
                <td class="px-4 py-3 text-gray-400">{{ $student->email }}</td>
                <td class="px-4 py-3">{{ $student->attendancePercentage() }}%</td>
                <td class="px-4 py-3">{{ $student->averageGrade() ?: '–' }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                        {{ $risk === 'high'   ? 'bg-red-50 text-red-600'
                        : ($risk === 'medium' ? 'bg-amber-50 text-amber-600'
                        :                       'bg-green-50 text-green-700') }}">
                        {{ $risk === 'high' ? 'Risico' : ($risk === 'medium' ? 'Let op' : 'Goed') }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <a href="{{ route('students.show', $student) }}"
                       class="text-xs text-blue-500 hover:underline">Bekijk</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-4 py-8 text-center text-gray-400 text-sm">
                    Geen studenten gevonden.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $students->links() }}</div>

{{-- Detail view: route('students.show') geeft een aparte pagina,
     maar als je show() ook in student.blade.php wil renderen,
     gebruik dan een @if($student ?? false) blok hieronder --}}

{{-- Modal: student toevoegen --}}
<div id="modal-add" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md shadow-lg">
        <h2 class="text-base font-medium mb-4">Student toevoegen</h2>
        <form method="POST" action="{{ route('students.store') }}" class="space-y-3">
            @csrf
            <input type="text" name="name" placeholder="Volledige naam" required
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-gray-400">
            <input type="text" name="student_number" placeholder="Studentnummer" required
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-gray-400">
            <input type="email" name="email" placeholder="E-mailadres" required
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-gray-400">
            <input type="text" name="class" placeholder="Klas (bijv. 4A)" required
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-gray-400">
            <input type="date" name="date_of_birth"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-gray-400">
            <div class="flex gap-2 pt-1">
                <button type="submit"
                        class="px-4 py-2 bg-gray-900 text-white text-sm rounded-lg hover:bg-gray-700">
                    Opslaan
                </button>
                <button type="button"
                        onclick="document.getElementById('modal-add').classList.add('hidden')"
                        class="px-4 py-2 border border-gray-200 text-sm rounded-lg hover:bg-gray-50">
                    Annuleren
                </button>
            </div>
        </form>
    </div>
</div>

@endsection