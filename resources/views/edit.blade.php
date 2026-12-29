<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Evaluation</h2></x-slot>
    <link rel="stylesheet" href="{{ asset('css/evaluation.css') }}">
    <main class="eval-container"><section class="eval-card"><form method="POST" action="{{ route('evaluations.update',$evaluation) }}">@csrf @method('PUT')
    <div class="eval-field"><label for="event_ID">Event</label><select id="event_ID" name="event_ID" required>@foreach($events as $event)<option value="{{ $event->event_ID }}" @selected(old('event_ID',$evaluation->event_ID)==$event->event_ID)>{{ $event->title }}</option>@endforeach</select></div>
    <div class="eval-field"><label for="respondent_name">Your Name</label><input id="respondent_name" name="respondent_name" value="{{ old('respondent_name',$evaluation->respondent_name) }}" required maxlength="150"></div>
    @php($ratingLabels = [5=>'Very Satisfied',4=>'Satisfied',3=>'Neutral',2=>'Dissatisfied',1=>'Very Dissatisfied'])
    @foreach($questionSections as $section=>$questions)<h2 class="eval-section-title">{{ $section }}</h2>@foreach($questions as $number=>$question)<fieldset class="eval-question"><legend>{{ $number }}. {{ $question }}</legend><div class="eval-ratings">@foreach($ratingLabels as $value=>$label)<label><input type="radio" name="q{{ $number }}" value="{{ $value }}" required @checked(old('q'.$number,$evaluation->{'q'.$number})==$value)> {{ $label }}</label>@endforeach</div></fieldset>@endforeach @endforeach
    <div class="eval-field"><label for="comments">Comments and Suggestions</label><textarea id="comments" name="comments" rows="5">{{ old('comments',$evaluation->comments) }}</textarea></div><div class="eval-actions"><button class="eval-btn">Save Changes</button><a class="eval-btn eval-btn-light" href="{{ route('evaluations.show',$evaluation) }}">Cancel</a></div></form></section></main>
</x-app-layout>
