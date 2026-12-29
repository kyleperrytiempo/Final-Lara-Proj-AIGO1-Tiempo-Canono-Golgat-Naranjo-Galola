<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $attendances = Attendance::with(['member', 'event'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->whereHas('member', function ($memberQuery) use ($search) {
                        $memberQuery->where('fullname', 'like', "%{$search}%");
                    })->orWhereHas('event', function ($eventQuery) use ($search) {
                        $eventQuery->where('event_name', 'like', "%{$search}%");
                    });
                });
            })
            ->orderByDesc('attd_date')
            ->paginate(10)
            ->withQueryString();

        return view('attendances.index', compact('attendances', 'search'));
    }

    public function create()
    {
        $members = Member::orderBy('fullname')->get();
        $events = Event::orderBy('event_name')->get();

        return view('attendances.create', compact('members', 'events'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_ID' => ['required', 'exists:members,member_ID'],
            'event_ID' => [
                'required',
                'exists:events,event_ID',
                Rule::unique('attendances', 'event_ID')
                    ->where(fn ($query) => $query->where('member_ID', $request->input('member_ID'))),
            ],
            'attd_date' => ['required', 'date'],
            'attd_status' => ['required', Rule::in(['Present', 'Absent', 'Late'])],
        ]);

        Attendance::create($validated);

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Attendance recorded successfully.');
    }

    public function show(Attendance $attendance)
    {
        $attendance->load(['member', 'event']);

        return view('attendances.show', compact('attendance'));
    }

    public function edit(Attendance $attendance)
    {
        $members = Member::orderBy('fullname')->get();
        $events = Event::orderBy('event_name')->get();

        return view('attendances.edit', compact('attendance', 'members', 'events'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'member_ID' => ['required', 'exists:members,member_ID'],
            'event_ID' => [
                'required',
                'exists:events,event_ID',
                Rule::unique('attendances', 'event_ID')
                    ->where(fn ($query) => $query->where('member_ID', $request->input('member_ID')))
                    ->ignore($attendance->attd_ID, 'attd_ID'),
            ],
            'attd_date' => ['required', 'date'],
            'attd_status' => ['required', Rule::in(['Present', 'Absent', 'Late'])],
        ]);

        $attendance->update($validated);

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Attendance updated successfully.');
    }

    public function destroy(Attendance $attendance)
    {
        abort_unless(auth()->user()?->role === 'Admin', 403);

        $attendance->delete();

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Attendance deleted successfully.');
    }
}
