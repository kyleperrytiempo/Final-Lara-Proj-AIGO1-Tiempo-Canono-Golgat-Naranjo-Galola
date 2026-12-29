<x-app-layout>
    <div class="mx-auto max-w-2xl p-6">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-800">Evaluation Details</h1>
            <a href="{{ route('evaluations.index') }}" class="text-blue-600 hover:underline">Back to list</a>
        </div>

        <div class="space-y-4 rounded-lg bg-white p-6 shadow">
            <div><span class="font-semibold">Evaluation ID:</span> {{ $evaluation->eval_ID }}</div>
            <div><span class="font-semibold">Member:</span> {{ $evaluation->member?->fullname ?? 'Member unavailable' }}</div>
            <div><span class="font-semibold">Event:</span> {{ $evaluation->event?->event_name ?? 'Event unavailable' }}</div>
            <div>
                <span class="font-semibold">Rating:</span>
                <span class="text-amber-500">{{ str_repeat('★', $evaluation->rating) }}{{ str_repeat('☆', 5 - $evaluation->rating) }}</span>
                ({{ $evaluation->rating }}/5)
            </div>
            <div><span class="font-semibold">Evaluation date:</span> {{ $evaluation->eval_date->format('F d, Y') }}</div>
            <a href="{{ route('evaluations.edit', $evaluation) }}" class="inline-block rounded-lg bg-indigo-600 px-4 py-2 text-white">Edit record</a>
        </div>
    </div>
</x-app-layout>
