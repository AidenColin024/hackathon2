@extends('layout')
@section('title', 'Vakken')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-medium">Vakken</h1>
    <button onclick="document.getElementById('modal-course').classList.remove('hidden')"
            class="px-4 py-2 bg-gray-900 text-white text-sm rounded-lg hover:bg-gray-700">
        + Vak toevoegen
    </button>
</div>

<div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr class="text-left text-xs text-gray-400">
                <th class="px-4 py-3 font-medium">Naam</th>
                <th class="px-4 py-3 font-medium">Code</th>
                <th class="px-4 py-3 font-medium">Klas</th>
                <th class="px-4 py-3 font-medium">Gem. cijfer</th>
                <th class="px-4 py-3 font-medium"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($courses as $course)
            <tr class="border-t border-gray-100 hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">{{ $course->name }}</td>
                <td class="px-4 py-3 text-gray-400 font-mono text-xs">{{ $course->code }}</td>
                <td class="px-4 py-3">{{ $course->class }}</td>
                <td class="px-4 py-3">
                    @php $avg = round($course->grades->avg('score') ?? 0, 1); @endphp
                    <span class="{{ $avg >= 7 ? 'text-green-700' : ($avg >= 5.5 ? 'text-amber-600' : 'text-red-500') }}">
                        {{ $avg ?: '–' }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <form method="POST" action="{{ route('courses.destroy', $course) }}"
                          onsubmit="return confirm('Vak verwijderen?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-red-400 hover:text-red-600">Verwijder</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 py-8 text-center text-gray-400 text-sm">
                    Nog geen vakken aangemaakt.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Modal: vak toevoegen --}}
<div id="modal-course" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-sm shadow-lg">
        <h2 class="text-base font-medium mb-4">Vak toevoegen</h2>
        <form method="POST" action="{{ route('courses.store') }}" class="space-y-3">
            @csrf
            <input type="text" name="name" placeholder="Vaknaam (bijv. Wiskunde)" required
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-gray-400">
            <input type="text" name="code" placeholder="Code (bijv. WISK)" required
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-gray-400">
            <input type="text" name="class" placeholder="Klas (bijv. 4A)" required
                   class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-gray-400">
            <div class="flex gap-2 pt-1">
                <button type="submit"
                        class="px-4 py-2 bg-gray-900 text-white text-sm rounded-lg hover:bg-gray-700">
                    Opslaan
                </button>
                <button type="button"
                        onclick="document.getElementById('modal-course').classList.add('hidden')"
                        class="px-4 py-2 border border-gray-200 text-sm rounded-lg hover:bg-gray-50">
                    Annuleren
                </button>
            </div>
        </form>
    </div>
</div>

@endsection