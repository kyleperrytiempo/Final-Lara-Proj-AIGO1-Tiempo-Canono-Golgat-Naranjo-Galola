<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Event Evaluations</h2></x-slot>
    <div class="py-8"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if (session('success')) <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-800">{{ session('success') }}</div> @endif
        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" action="{{ route('evaluations.index') }}" class="flex gap-2">
                <input name="search" value="{{ $search }}" placeholder="Search name or event..." class="rounded-md border-gray-300 shadow-sm">
                <button class="rounded-md bg-gray-800 px-4 py-2 text-white">Search</button>
            </form>
            <a href="{{ route('evaluations.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-center text-white hover:bg-indigo-700">+ New Evaluation</a>
        </div>
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg"><div class="overflow-x-auto p-6">
            <table class="min-w-full divide-y divide-gray-200 text-sm"><thead><tr class="text-left text-gray-600"><th class="px-3 py-3">Respondent</th><th class="px-3 py-3">Event</th><th class="px-3 py-3">Submitted</th><th class="px-3 py-3">Actions</th></tr></thead><tbody class="divide-y divide-gray-100">
            @forelse ($evaluations as $evaluation)
                <tr><td class="px-3 py-3 font-medium">{{ $evaluation->respondent_name }}</td><td class="px-3 py-3">{{ $evaluation->event?->title ?? 'Event deleted' }}</td><td class="px-3 py-3">{{ $evaluation->created_at->format('M d, Y') }}</td><td class="px-3 py-3"><a class="text-indigo-600 hover:underline" href="{{ route('evaluations.show', $evaluation) }}">View</a> <span class="text-gray-300">|</span> <a class="text-blue-600 hover:underline" href="{{ route('evaluations.edit', $evaluation) }}">Edit</a>
                <form class="inline" method="POST" action="{{ route('evaluations.destroy', $evaluation) }}" onsubmit="return confirm('Delete this evaluation?')">@csrf @method('DELETE') <button class="ml-1 text-red-600 hover:underline">Delete</button></form></td></tr>
            @empty <tr><td colspan="4" class="px-3 py-8 text-center text-gray-500">No evaluations found yet.</td></tr> @endforelse
            </tbody></table><div class="mt-5">{{ $evaluations->links() }}</div>
        </div></div>
    </div></div>
</x-app-layout>
