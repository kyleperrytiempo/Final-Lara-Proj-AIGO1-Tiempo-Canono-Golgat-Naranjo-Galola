<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Event Evaluation</h2></x-slot>
    <link rel="stylesheet" href="{{ asset('css/evaluation.css') }}">
    <main class="eval-container">
        @if(session('success'))<div class="eval-alert">{{ session('success') }}</div>@endif
        <header class="eval-heading"><h1>Event Evaluation</h1><p>Share your thoughts and help us improve future organization events.</p></header>
        <section class="eval-welcome"><h2>Your Feedback Matters</h2><p>Your opinions and suggestions help the organization improve its activities and create better experiences for all members.</p></section>
        <section class="eval-card"><h2>Choose an Event to Evaluate</h2><p>Select an event from the Events module. Events shown here come directly from the shared events database.</p>
            @forelse($events as $event)
                <div class="eval-event"><div><h3>{{ $event->title }}</h3><p>{{ \Illuminate\Support\Carbon::parse($event->event_date)->format('F d, Y') }} @if($event->location) · {{ $event->location }} @endif</p><p>{{ $event->description }}</p></div><a class="eval-btn" href="{{ route('evaluations.create', ['event_ID' => $event->event_id]) }}">Evaluate Event</a><a class="eval-btn eval-btn-light" href="{{ route('evaluations.event', $event) }}">View Feedback</a></div>
            @empty <p>No events are available yet. Please check the Events page or ask an administrator to add an event.</p> @endforelse
            <div class="eval-pagination">{{ $events->links() }}</div>
        </section>
        <section class="eval-card"><h2>Recent Submissions</h2>
            @if($evaluations->isEmpty())<p>No evaluations have been submitted yet.</p>@else
            <div class="eval-table-wrap"><table class="eval-table"><thead><tr><th>Respondent</th><th>Event</th><th>Date Submitted</th><th></th></tr></thead><tbody>
            @foreach($evaluations as $evaluation)<tr><td>{{ $evaluation->respondent_name }}</td><td>{{ $evaluation->event?->title ?? 'Event unavailable' }}</td><td>{{ $evaluation->created_at->format('M d, Y') }}</td><td><a href="{{ route('evaluations.show', $evaluation) }}">View</a></td></tr>@endforeach
            </tbody></table></div>{{ $evaluations->links() }}@endif
        </section>
    </main>
</x-app-layout>
