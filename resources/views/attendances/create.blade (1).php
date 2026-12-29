<x-app-layout>
    <div class="mx-auto max-w-7xl p-6">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Attendance Management</h1>
                <p class="text-sm text-gray-500">Record and manage member attendance at events.</p>
            </div>
            <a href="{{ route('attendances.create') }}"
               class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                + Add Attendance
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-100 p-3 text-green-800">{{ session('success') }}</div>
        @endif

        <form method="GET" action="{{ route('attendances.index') }}" class="mb-4 flex gap-2">
            <input type="search" name="search" value="{{ $search }}"
                   placeholder="Search member or event..."
                   class="w-full max-w-md rounded-lg border-gray-300 shadow-sm">
            <button class="rounded-lg bg-gray-800 px-4 py-2 text-white">Search</button>
            @if ($search !== '')
                <a href="{{ route('attendances.index') }}" class="rounded-lg border px-4 py-2">Clear</a>
            @endif
        </form>

        <div class="overflow-x-auto rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Member</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Event</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($attendances as $attendance)
                        <tr>
                            <td class="px-4 py-3">{{ $attendance->attd_ID }}</td>
                            <td class="px-4 py-3">{{ $attendance->member?->fullname ?? 'Member unavailable' }}</td>
                            <td class="px-4 py-3">{{ $attendance->event?->event_name ?? 'Event unavailable' }}</td>
                            <td class="px-4 py-3">{{ $attendance->attd_date->format('M d, Y') }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-1 text-xs font-semibold
                                    {{ $attendance->attd_status === 'Present' ? 'bg-green-100 text-green-800' : ($attendance->attd_status === 'Late' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ $attendance->attd_status }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-sm">
                                <a class="text-blue-600 hover:underline" href="{{ route('attendances.show', $attendance) }}">View</a>
                                <a class="ml-2 text-indigo-600 hover:underline" href="{{ route('attendances.edit', $attendance) }}">Edit</a>
                                @if (auth()->user()->role === 'Admin')
                                    <form class="ml-2 inline" method="POST"
                                          action="{{ route('attendances.destroy', $attendance) }}"
                                          onsubmit="return confirm('Delete this attendance record?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No attendance records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $attendances->links() }}</div>
    </div>
</x-app-layout>
