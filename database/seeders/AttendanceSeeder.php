<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {

            Attendance::create([

                'member_ID' => $i,

                'event_ID' => $i,

                'attd_date' => '2026-12-18',

                'attd_status' => 'Present',

            ]);

        }
    }
}
