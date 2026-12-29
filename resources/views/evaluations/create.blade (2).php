<x-app-layout>
    <div class="mx-auto max-w-2xl p-6">
        <h1 class="mb-2 text-2xl font-bold text-gray-800">Add Event Evaluation</h1>
        <p class="mb-6 text-sm text-gray-500">Select a member and event, then submit a rating.</p>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                Please correct the highlighted fields.
            </div>
        @endif

        <form method="POST" action="{{ route('evaluations.store') }}" class="rounded-lg bg-white p-6 shadow">
            @csrf
            @include('evaluations._form', ['submitLabel' => 'Save Evaluation'])
        </form>
    </div>
</x-app-layout>
