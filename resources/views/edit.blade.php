<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Evaluation</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-4xl sm:px-6 lg:px-8"><div class="overflow-hidden bg-white p-6 shadow-sm sm:rounded-lg">
        <form method="POST" action="{{ route('evaluations.update', $evaluation) }}">@csrf @method('PUT') @include('evaluations._form', ['buttonText' => 'Save Changes'])</form>
    </div></div></div>
</x-app-layout>
