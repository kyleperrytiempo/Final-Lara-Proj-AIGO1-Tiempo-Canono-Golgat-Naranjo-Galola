<x-app-layout>
    <div class="mx-auto max-w-2xl p-6">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-800">Attendance Details</h1>
            <a href="{{ route('attendances.index') }}" class="text-blue-600 hover:underline">Back to list</a>
        </div>

        <div class="space-y-4 rounded-lg bg-white p-6 shadow">
            <div><span class="font-semibold">Attendance ID:</span> {{ $attendance->attd_ID }}</div>
            <div><span class="font-semibold">Member:</span> {{ $attendance->member?->fullname ?? 'Member unavailable' }}</div>
            <div><span class="font-semibold">Event:</span> {{ $attendance->event?->event_name ?? 'Event unavailable' }}</div>
            <div><span class="font-semibold">Date:</span> {{ $attendance->attd_date->format('F d, Y') }}</div>
            <div><span class="font-semibold">Status:</span> {{ $attendance->attd_status }}</div>
            <a href="{{ route('attendances.edit', $attendance) }}" class="inline-block rounded-lg bg-indigo-600 px-4 py-2 text-white">Edit record</a>
        </div>
    </div>
</x-app-layout>
