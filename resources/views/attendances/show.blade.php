<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Attendance Details') }}</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 text-sm text-gray-700 dark:text-gray-300 space-y-2">
            <p><span class="font-medium">Member:</span> {{ $attendance->member->fullname ?? '—' }}</p>
            <p><span class="font-medium">Event:</span> {{ $attendance->event->evnt_name ?? '—' }}</p>
            <p><span class="font-medium">Date:</span> {{ $attendance->attd_date->format('M d, Y') }}</p>
            <p><span class="font-medium">Status:</span> {{ ucfirst($attendance->attd_status) }}</p>
        </div>
        <div class="mt-4 flex gap-4">
            <a href="{{ route('attendances.edit', $attendance) }}" class="text-yellow-600 text-sm hover:underline">Edit</a>
            <a href="{{ route('attendances.index') }}" class="text-blue-600 text-sm hover:underline">← Back to list</a>
        </div>
    </div>
</x-app-layout>
