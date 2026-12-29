<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Evaluation Details</h2></x-slot>
    <link rel="stylesheet" href="{{ asset('css/evaluation.css') }}">
    <main class="eval-container"><section class="eval-card"><div class="eval-heading"><h1>Evaluation Details</h1><p>{{ $evaluation->event?->title ?? 'Event unavailable' }} · Submitted by {{ $evaluation->respondent_name }} on {{ $evaluation->created_at->format('M d, Y') }}</p></div>
    @foreach($questionSections as $section=>$questions)<h2 class="eval-section-title">{{ $section }}</h2>@foreach($questions as $number=>$question)<div class="eval-result-row"><span>{{ $number }}. {{ $question }}</span><strong>{{ [1=>'Very Dissatisfied',2=>'Dissatisfied',3=>'Neutral',4=>'Satisfied',5=>'Very Satisfied'][$evaluation->{'q'.$number}] }}</strong></div>@endforeach @endforeach
    <h2 class="eval-section-title">Comments and Suggestions</h2><p>{{ $evaluation->comments ?: 'No comments provided.' }}</p><div class="eval-actions"><a class="eval-btn" href="{{ route('evaluations.edit',$evaluation) }}">Edit</a><a class="eval-btn eval-btn-light" href="{{ route('evaluations.index') }}">Back</a></div></section></main>
</x-app-layout>
