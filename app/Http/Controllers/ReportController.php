<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Attendance;
use App\Models\Evaluation;

class ReportController extends Controller
{
    public function index(){
        $events = Event::all();
        $attendaces = Attendance::with(['member', 'event'])->get();
        $evaluations = Evaluation::with(['member', 'event'])->get();
        return view('reports', compact(
                'events',
                'attendances',
                'evaluations'
        ));
    }
}
