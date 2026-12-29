<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Event;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EvaluationController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $evaluations = Evaluation::with(['member', 'event'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->whereHas('member', function ($memberQuery) use ($search) {
                        $memberQuery->where('fullname', 'like', "%{$search}%");
                    })->orWhereHas('event', function ($eventQuery) use ($search) {
                        $eventQuery->where('event_name', 'like', "%{$search}%");
                    });
                });
            })
            ->orderByDesc('eval_date')
            ->paginate(10)
            ->withQueryString();

        return view('evaluations.index', compact('evaluations', 'search'));
    }

    public function create()
    {
        $members = Member::orderBy('fullname')->get();
        $events = Event::orderBy('event_name')->get();

        return view('evaluations.create', compact('members', 'events'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_ID' => ['required', 'exists:members,member_ID'],
            'event_ID' => [
                'required',
                'exists:events,event_ID',
                Rule::unique('evaluations', 'event_ID')
                    ->where(fn ($query) => $query->where('member_ID', $request->input('member_ID'))),
            ],
            'rating' => ['required', 'integer', 'between:1,5'],
            'eval_date' => ['required', 'date'],
        ]);

        Evaluation::create($validated);

        return redirect()
            ->route('evaluations.index')
            ->with('success', 'Evaluation saved successfully.');
    }

    public function show(Evaluation $evaluation)
    {
        $evaluation->load(['member', 'event']);

        return view('evaluations.show', compact('evaluation'));
    }

    public function edit(Evaluation $evaluation)
    {
        $members = Member::orderBy('fullname')->get();
        $events = Event::orderBy('event_name')->get();

        return view('evaluations.edit', compact('evaluation', 'members', 'events'));
    }

    public function update(Request $request, Evaluation $evaluation)
    {
        $validated = $request->validate([
            'member_ID' => ['required', 'exists:members,member_ID'],
            'event_ID' => [
                'required',
                'exists:events,event_ID',
                Rule::unique('evaluations', 'event_ID')
                    ->where(fn ($query) => $query->where('member_ID', $request->input('member_ID')))
                    ->ignore($evaluation->eval_ID, 'eval_ID'),
            ],
            'rating' => ['required', 'integer', 'between:1,5'],
            'eval_date' => ['required', 'date'],
        ]);

        $evaluation->update($validated);

        return redirect()
            ->route('evaluations.index')
            ->with('success', 'Evaluation updated successfully.');
    }

    public function destroy(Evaluation $evaluation)
    {
        abort_unless(auth()->user()?->role === 'Admin', 403);

        $evaluation->delete();

        return redirect()
            ->route('evaluations.index')
            ->with('success', 'Evaluation deleted successfully.');
    }
}
