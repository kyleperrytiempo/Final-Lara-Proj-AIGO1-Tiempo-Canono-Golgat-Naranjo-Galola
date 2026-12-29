<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Member;
use App\Models\Event;
use App\Models\Attendance;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $members = Member::all();
        $events  = Event::all();

        foreach ($events as $event) {
            foreach ($members as $member) {
                Attendance::create([
                    'event_id'   => $event->event_id,
                    'member_id'  => $member->member_id,
                    'attd_date'  => $event->event_date,
                    'attd_status'=> fake()->randomElement(['present', 'present', 'present', 'absent', 'late', 'excused']),
                ]);
            }
        }
    }
}