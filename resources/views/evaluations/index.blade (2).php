<x-app-layout>
    <div class="mx-auto max-w-7xl p-6">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Evaluation Management</h1>
                <p class="text-sm text-gray-500">View and manage member feedback ratings for events.</p>
            </div>
            <a href="{{ route('evaluations.create') }}"
               class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                + Add Evaluation
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-100 p-3 text-green-800">{{ session('success') }}</div>
        @endif

        <form method="GET" action="{{ route('evaluations.index') }}" class="mb-4 flex gap-2">
            <input type="search" name="search" value="{{ $search }}"
                   placeholder="Search member or event..."
                   class="w-full max-w-md rounded-lg border-gray-300 shadow-sm">
            <button class="rounded-lg bg-gray-800 px-4 py-2 text-white">Search</button>
            @if ($search !== '')
                <a href="{{ route('evaluations.index') }}" class="rounded-lg border px-4 py-2">Clear</a>
            @endif
        </form>

        <div class="overflow-x-auto rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Member</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Event</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Rating</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($evaluations as $evaluation)
                        <tr>
                            <td class="px-4 py-3">{{ $evaluation->eval_ID }}</td>
                            <td class="px-4 py-3">{{ $evaluation->member?->fullname ?? 'Member unavailable' }}</td>
                            <td class="px-4 py-3">{{ $evaluation->event?->event_name ?? 'Event unavailable' }}</td>
                            <td class="px-4 py-3">
                                <span class="text-amber-500">{{ str_repeat('★', $evaluation->rating) }}{{ str_repeat('☆', 5 - $evaluation->rating) }}</span>
                                <span class="text-sm text-gray-600">({{ $evaluation->rating }}/5)</span>
                            </td>
                            <td class="px-4 py-3">{{ $evaluation->eval_date->format('M d, Y') }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-sm">
                                <a class="text-blue-600 hover:underline" href="{{ route('evaluations.show', $evaluation) }}">View</a>
                                <a class="ml-2 text-indigo-600 hover:underline" href="{{ route('evaluations.edit', $evaluation) }}">Edit</a>
                                @if (auth()->user()->role === 'Admin')
                                    <form class="ml-2 inline" method="POST"
                                          action="{{ route('evaluations.destroy', $evaluation) }}"
                                          onsubmit="return confirm('Delete this evaluation?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No evaluations found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $evaluations->links() }}</div>
    </div>
</x-app-layout>
