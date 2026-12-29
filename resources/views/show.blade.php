<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Evaluation Details</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
        @if(session('success'))<div class="mb-4 rounded-lg bg-green-100 p-4 text-green-800">{{ session('success') }}</div>@endif
        <div class="overflow-hidden bg-white p-6 shadow-sm sm:rounded-lg"><div class="mb-6 border-b pb-4"><p><strong>Event:</strong> {{ $evaluation->event?->title ?? 'Event deleted' }}</p><p><strong>Respondent:</strong> {{ $evaluation->respondent_name }}</p><p><strong>Submitted:</strong> {{ $evaluation->created_at->format('F d, Y h:i A') }}</p></div>
        @foreach($questionSections as $section => $questions)<h3 class="mb-3 mt-6 text-lg font-semibold text-gray-800">{{ $section }}</h3>@foreach($questions as $number => $question)<div class="flex flex-col justify-between gap-1 border-b py-3 sm:flex-row"><span>{{ $number }}. {{ $question }}</span><span class="font-semibold text-indigo-700">{{ [1=>'Very Dissatisfied',2=>'Dissatisfied',3=>'Neutral',4=>'Satisfied',5=>'Very Satisfied'][$evaluation->{'q'.$number}] }}</span></div>@endforeach @endforeach
        <h3 class="mb-2 mt-6 text-lg font-semibold">Comments and Suggestions</h3><p class="whitespace-pre-line text-gray-700">{{ $evaluation->comments ?: 'No comments provided.' }}</p>
        <div class="mt-6 flex gap-3"><a href="{{ route('evaluations.edit', $evaluation) }}" class="rounded-md bg-indigo-600 px-4 py-2 text-white">Edit</a><a href="{{ route('evaluations.index') }}" class="rounded-md border px-4 py-2">Back to Evaluations</a></div>
        </div>
    </div></div>
</x-app-layout>
