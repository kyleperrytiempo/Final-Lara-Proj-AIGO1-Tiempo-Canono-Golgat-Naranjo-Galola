<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Event;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    private function questions(): array
    {
        return [
            'A. Event Organization and Preparation' => [1=>'The event was well-organized and properly planned.',2=>'The event started and ended on schedule.',3=>'The organizers were prepared and responsive.'],
            'B. Event Program and Activities' => [4=>'The program was interesting and engaging.',5=>'The activities were appropriate for the event.',6=>'The event provided useful and meaningful experiences.'],
            'C. Venue and Facilities' => [7=>'The venue was clean, comfortable, and suitable.',8=>'The facilities and equipment were adequate.'],
            'D. Communication and Coordination' => [9=>'The event information and instructions were clear.',10=>'The organizers and participants communicated effectively.'],
            'E. Overall Satisfaction' => [11=>'Overall, I am satisfied with the event.',12=>'I would recommend similar organization events to other members.'],
        ];
    }

    public function index()
    {
        $events = Event::orderBy('event_date')->paginate(8, ['*'], 'events_page');
        $evaluations = Evaluation::with('event')->latest()->paginate(10);
        return view('evaluations.index', compact('events','evaluations'));
    }

    public function create(Request $request)
    {
        $events = Event::orderBy('event_date')->get();
        $questionSections = $this->questions();
        return view('evaluations.create', compact('events','questionSections'));
    }

    public function store(Request $request)
    {
        $evaluation = Evaluation::create($this->validatedData($request));
        return redirect()->route('evaluations.show',$evaluation)->with('success','Evaluation submitted successfully. Thank you for your feedback!');
    }

    public function show(Evaluation $evaluation)
    {
        $evaluation->load('event');
        $questionSections = $this->questions();
        return view('evaluations.show', compact('evaluation','questionSections'));
    }

    public function edit(Evaluation $evaluation)
    {
        $events = Event::orderBy('event_date')->get();
        $questionSections = $this->questions();
        return view('evaluations.edit', compact('evaluation','events','questionSections'));
    }

    public function update(Request $request, Evaluation $evaluation)
    {
        $evaluation->update($this->validatedData($request));
        return redirect()->route('evaluations.show',$evaluation)->with('success','Evaluation updated successfully.');
    }

    public function destroy(Evaluation $evaluation)
    {
        $evaluation->delete();
        return redirect()->route('evaluations.index')->with('success','Evaluation deleted successfully.');
    }

    public function eventFeedback(Event $event)
    {
        $evaluations = Evaluation::where('event_ID',$event->event_id)->latest()->get();
        $ratings = $evaluations->flatMap(fn($item)=>collect(range(1,12))->map(fn($n)=>$item->{'q'.$n}));
        $averageRating = $ratings->isEmpty() ? '—' : number_format($ratings->avg(),2);
        return view('evaluations.event-feedback',compact('event','evaluations','averageRating'));
    }

    private function validatedData(Request $request): array
    {
        $rules = ['event_ID'=>['required','exists:events,event_id'],'respondent_name'=>['required','string','max:150'],'comments'=>['nullable','string','max:3000']];
        for($i=1;$i<=12;$i++) $rules['q'.$i]=['required','integer','between:1,5'];
        return $request->validate($rules);
    }
}
