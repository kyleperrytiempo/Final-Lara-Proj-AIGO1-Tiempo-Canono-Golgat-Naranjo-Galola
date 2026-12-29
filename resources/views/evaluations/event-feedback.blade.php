<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Event Feedback Details</h2></x-slot>
    <link rel="stylesheet" href="{{ asset('css/evaluation.css') }}">
    <main class="eval-container"><section class="eval-card"><div class="eval-heading"><h1>{{ $event->title }}</h1><p>Evaluation results and comments submitted by respondents.</p></div>
    <div class="eval-summary"><div><strong>{{ $evaluations->count() }}</strong><span>Total Responses</span></div><div><strong>{{ $averageRating }}</strong><span>Average Rating / 5</span></div></div>
    @if($evaluations->isEmpty())<p>No feedback has been submitted for this event yet.</p>@else
    <h2 class="eval-section-title">Individual Responses</h2>@foreach($evaluations as $evaluation)<article class="eval-comment"><strong>{{ $evaluation->respondent_name }}</strong><small>{{ $evaluation->created_at->format('M d, Y') }}</small><p>{{ $evaluation->comments ?: 'No comment provided.' }}</p><a href="{{ route('evaluations.show',$evaluation) }}">View full evaluation</a></article>@endforeach @endif
    <a class="eval-btn eval-btn-light" href="{{ route('evaluations.index') }}">Back to Evaluations</a></section></main>
</x-app-layout>
