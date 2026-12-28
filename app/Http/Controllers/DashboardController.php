<?php

namespace App\Http\Controllers;

use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $memberCount = class_exists(\App\Models\Member::class) ? \App\Models\Member::count() : 0;
        $eventCount = class_exists(\App\Models\Event::class) ? \App\Models\Event::count() : 0;
        $attendanceCount = class_exists(\App\Models\Attendance::class) ? \App\Models\Attendance::count() : 0;
        $evaluationCount = class_exists(\App\Models\Evaluation::class) ? \App\Models\Evaluation::count() : 0;

        $monthlyAttendance = class_exists(\App\Models\Attendance::class)
            ? \App\Models\Attendance::selectRaw('MONTH(attd_date) as m, COUNT(*) as total')
                ->groupBy('m')->pluck('total', 'm')->toArray()
            : [];

        return view('dashboard', [
            'userCount' => User::count(),
            'memberCount' => $memberCount,
            'eventCount' => $eventCount,
            'attendanceCount' => $attendanceCount,
            'evaluationCount' => $evaluationCount,
            'monthlyData' => array_replace(array_fill(1, 12, 0), $monthlyAttendance),
        ]);
    }
}