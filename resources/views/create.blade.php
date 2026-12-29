<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Submit Event Evaluation</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-4xl sm:px-6 lg:px-8"><div class="overflow-hidden bg-white p-6 shadow-sm sm:rounded-lg">
        <p class="mb-6 text-sm text-gray-600">Choose the event you attended, enter your name, and rate each statement. All 12 ratings are required.</p>
        @if($events->isEmpty())<div class="rounded-lg bg-yellow-50 p-4 text-yellow-800">There are no events available yet. Please ask an administrator to add an event first.</div>@else
        <form method="POST" action="{{ route('evaluations.store') }}">@csrf @include('evaluations._form', ['buttonText' => 'Submit Evaluation'])</form>@endif
    </div></div></div>
</x-app-layout>
