<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\Member;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $attendances = Attendance::with(['member', 'event'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('member', fn ($m) => $m->where('fullname', 'like', "%{$search}%"))
                        ->orWhereHas('event', fn ($e) => $e->where('title', 'like', "%{$search}%"));
                });
            })
            ->latest('attd_date')
            ->paginate(10)
            ->withQueryString();

        return view('attendances.index', compact('attendances', 'search'));
    }

    public function create()
    {
        return view('attendances.create', $this->options());
    }

    public function store(Request $request)
    {
        Attendance::create($this->validatedData($request));

        return redirect()->route('attendances.index')->with('success', 'Attendance recorded successfully.');
    }

    public function show(Attendance $attendance)
    {
        return view('attendances.show', compact('attendance'));
    }

    public function edit(Attendance $attendance)
    {
        return view('attendances.edit', compact('attendance') + $this->options());
    }

    public function update(Request $request, Attendance $attendance)
    {
        $attendance->update($this->validatedData($request));

        return redirect()->route('attendances.index')->with('success', 'Attendance updated successfully.');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()->route('attendances.index')->with('success', 'Attendance deleted successfully.');
    }

    private function options(): array
    {
        return [
            'members' => Member::orderBy('fullname')->get(),
            'events' => Event::orderBy('event_date')->get(),
        ];
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'member_id' => ['required', 'exists:members,member_id'],
            'event_id' => ['required', 'exists:events,event_id'],
            'attd_date' => ['required', 'date'],
            'attd_status' => ['required', 'in:present,absent,late,excused'],
        ]);
    }
}
