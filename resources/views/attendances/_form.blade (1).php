<x-app-layout>
    <div class="mx-auto max-w-2xl p-6">
        <h1 class="mb-2 text-2xl font-bold text-gray-800">Add Attendance</h1>
        <p class="mb-6 text-sm text-gray-500">Choose a member and an event, then record the attendance.</p>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                Please correct the highlighted fields.
            </div>
        @endif

        <form method="POST" action="{{ route('attendances.store') }}" class="rounded-lg bg-white p-6 shadow">
            @csrf
            @include('attendances._form', ['submitLabel' => 'Save Attendance'])
        </form>
    </div>
</x-app-layout>
