<x-app-layout>
    <div class="mx-auto max-w-2xl p-6">
        <h1 class="mb-2 text-2xl font-bold text-gray-800">Edit Evaluation</h1>
        <p class="mb-6 text-sm text-gray-500">Update the selected evaluation record.</p>

        <form method="POST" action="{{ route('evaluations.update', $evaluation) }}" class="rounded-lg bg-white p-6 shadow">
            @csrf
            @method('PUT')
            @include('evaluations._form', ['submitLabel' => 'Update Evaluation'])
        </form>
    </div>
</x-app-layout>
