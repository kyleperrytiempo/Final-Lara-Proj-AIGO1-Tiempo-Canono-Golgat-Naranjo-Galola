<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Event Evaluation Questionnaire</h2></x-slot>
    <link rel="stylesheet" href="{{ asset('css/evaluation.css') }}">
    <main class="eval-container"><header class="eval-heading"><h1>Event Evaluation Questionnaire</h1><p>Please rate each statement based on your experience.</p></header>
    <section class="eval-card">
        @if($events->isEmpty())<p>No events are currently available.</p>@else
        <form method="POST" action="{{ route('evaluations.store') }}">@csrf
            <div class="eval-field"><label for="event_ID">Select Event</label><select id="event_ID" name="event_ID" required><option value="">Choose an event</option>@foreach($events as $event)<option value="{{ $event->event_id }}" @selected(old('event_ID', request('event_ID')) == $event->event_id)>{{ $event->title }} — {{ \Illuminate\Support\Carbon::parse($event->event_date)->format('M d, Y') }}</option>@endforeach</select>@error('event_ID')<small>{{ $message }}</small>@enderror</div>
            <div class="eval-field"><label for="respondent_name">Your Name</label><input id="respondent_name" name="respondent_name" value="{{ old('respondent_name') }}" maxlength="150" required placeholder="Enter your name">@error('respondent_name')<small>{{ $message }}</small>@enderror</div>
            <div class="eval-rating-guide"><strong>Rating Scale</strong><p>5 – Very Satisfied · 4 – Satisfied · 3 – Neutral · 2 – Dissatisfied · 1 – Very Dissatisfied</p></div>
            @php($ratingLabels = [5=>'Very Satisfied',4=>'Satisfied',3=>'Neutral',2=>'Dissatisfied',1=>'Very Dissatisfied'])
            @foreach($questionSections as $section => $questions)<h2 class="eval-section-title">{{ $section }}</h2>
                @foreach($questions as $number => $question)<fieldset class="eval-question"><legend>{{ $number }}. {{ $question }}</legend><div class="eval-ratings">@foreach($ratingLabels as $value=>$label)<label><input type="radio" name="q{{ $number }}" value="{{ $value }}" required @checked(old('q'.$number)==$value)> {{ $label }}</label>@endforeach</div>@error('q'.$number)<small>{{ $message }}</small>@enderror</fieldset>@endforeach
            @endforeach
            <h2 class="eval-section-title">F. Comments and Suggestions (Optional)</h2><div class="eval-field"><label for="comments">Please share comments, suggestions, or recommendations.</label><textarea id="comments" name="comments" rows="5" maxlength="3000" placeholder="Write your comments and suggestions here...">{{ old('comments') }}</textarea>@error('comments')<small>{{ $message }}</small>@enderror</div>
            <div class="eval-actions"><button class="eval-btn" type="submit">Submit Evaluation</button><a class="eval-btn eval-btn-light" href="{{ route('evaluations.index') }}">Back</a></div>
        </form>@endif
    </section></main>
</x-app-layout>
