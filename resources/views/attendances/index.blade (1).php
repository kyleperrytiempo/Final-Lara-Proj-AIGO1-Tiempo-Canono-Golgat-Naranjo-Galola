<x-app-layout>
    <div class="mx-auto max-w-7xl p-6">
        <h1 class="mb-4 text-2xl font-bold">Attendance Management</h1>
        @if (session('success'))
            <div class="mb-4 rounded bg-green-100 p-3 text-green-800">{{ session('success') }}</div>
        @endif

        <a href="{{ route('attendances.create') }}" class="rounded bg-blue-600 px-4 py-2 text-white">+ Add Attendance</a>

        <form method="GET" action="{{ route('attendances.index') }}" class="my-4 flex gap-2">
            <input type="search" name="search" value="{{ $search ?? request('search') }}"
                   placeholder="Search member or event" class="rounded border-gray-300">
            <button class="rounded bg-gray-800 px-4 py-2 text-white">Search</button>
        </form>

        <div class="overflow-x-auto rounded bg-white shadow">
            <table class="min-w-full divide-y">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-left">ID</th><th class="p-3 text-left">Member</th>
                        <th class="p-3 text-left">Event</th><th class="p-3 text-left">Date</th>
                        <th class="p-3 text-left">Status</th><th class="p-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attendances as $attendance)
                        <tr class="border-t">
                            <td class="p-3">{{ $attendance->attd_ID }}</td>
                            <td class="p-3">{{ $attendance->member?->fullname ?? 'Member unavailable' }}</td>
                            <td class="p-3">{{ $attendance->event?->event_name ?? 'Event unavailable' }}</td>
                            <td class="p-3">{{ $attendance->attd_date->format('M d, Y') }}</td>
                            <td class="p-3">{{ $attendance->attd_status }}</td>
                            <td class="p-3">
                                <a class="text-blue-600" href="{{ route('attendances.show', $attendance) }}">View</a>
                                <a class="ml-2 text-indigo-600" href="{{ route('attendances.edit', $attendance) }}">Edit</a>
                                @if (auth()->user()->role === 'Admin')
                                    <form class="ml-2 inline" method="POST"
                                          action="{{ route('attendances.destroy', $attendance) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this attendance record?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6 text-center text-gray-500">No attendance records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $attendances->links() }}</div>
    </div>
</x-app-layout>
