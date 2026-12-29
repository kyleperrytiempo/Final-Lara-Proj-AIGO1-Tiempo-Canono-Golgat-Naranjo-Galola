<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $event->title }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('events.edit', $event) }}"
                   class="px-3 py-1.5 bg-amber-500 text-white rounded text-sm hover:bg-amber-600">
                    Edit
                </a>
                <a href="{{ route('events.index') }}"
                   class="px-3 py-1.5 bg-gray-200 text-gray-800 rounded text-sm hover:bg-gray-300">
                    Back
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-3 text-sm">
                <div><span class="font-semibold text-gray-700">Date:</span> {{ $event->event_date }}</div>
                <div><span class="font-semibold text-gray-700">Location:</span> {{ $event->location }}</div>
                <div>
                    <span class="font-semibold text-gray-700">Description:</span>
                    <p class="mt-1 text-gray-600">{{ $event->description ?: 'No description provided.' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>