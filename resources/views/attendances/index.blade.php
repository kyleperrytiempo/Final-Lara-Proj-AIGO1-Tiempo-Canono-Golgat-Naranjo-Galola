<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black-800 dark:text-black-200 leading-tight">{{ __('Attendance') }}</h2>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
        @endif

        <div class="flex justify-between items-center mb-4">
            <form method="GET" action="{{ route('attendances.index') }}" class="flex gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search member or event..."
                       class="rounded-md border-gray-300 dark:bg-gray-500 dark:text-white text-sm">
                <button class="bg-blue-600 text-white px-3 py-2 rounded-md text-sm">Search</button>
            </form>
            <a href="{{ route('attendances.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">+ Add Attendance</a>
        </div>

        <div class="bg-gray-300 shadow rounded-lg overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-500 dark:bg-gray-400 text-left">
                    <tr>
                        <th class="px-4 py-3">Member</th>
                        <th class="px-4 py-3">Event</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attendances as $attendance)
                        <tr class="border-t dark:border-gray-700">
                            <td class="px-4 py-3 font-medium">{{ $attendance->member->fullname ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $attendance->event->title ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $attendance->attd_date->format('M d, Y') }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded text-xs text-white
                                    {{ $attendance->attd_status === 'present' ? 'bg-green-500' : '' }}
                                    {{ $attendance->attd_status === 'absent' ? 'bg-red-500' : '' }}
                                    {{ $attendance->attd_status === 'late' ? 'bg-yellow-500' : '' }}
                                    {{ $attendance->attd_status === 'excused' ? 'bg-blue-500' : '' }}">
                                    {{ ucfirst($attendance->attd_status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('attendances.show', $attendance) }}" class="text-blue-600 hover:underline">View</a>
                                <a href="{{ route('attendances.edit', $attendance) }}" class="text-yellow-600 hover:underline">Edit</a>
                                @if (auth()->user()->role === 'admin')
                                    <button onclick="openDeleteModal({{ $attendance->attd_ID }}, {{ \Illuminate\Support\Js::from($attendance->member->fullname ?? 'record') }})"
                                            class="text-red-600 hover:underline">Delete</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No attendance records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $attendances->links() }}</div>
    </div>

    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-96">
            <h3 class="text-lg font-semibold mb-2 text-gray-800 dark:text-gray-200">Delete Record</h3>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">Delete attendance record for <span id="deleteName" class="font-semibold"></span>?</p>
            <form id="deleteForm" method="POST">
                @csrf @method('DELETE')
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-300 rounded-md text-sm">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md text-sm hover:bg-red-700">Delete</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openDeleteModal(id, name) {
            document.getElementById('deleteName').textContent = name;
            document.getElementById('deleteForm').action = '/attendances/' + id;
            const m = document.getElementById('deleteModal');
            m.classList.remove('hidden'); m.classList.add('flex');
        }
        function closeDeleteModal() {
            const m = document.getElementById('deleteModal');
            m.classList.add('hidden'); m.classList.remove('flex');
        }
    </script>
</x-app-layout>
