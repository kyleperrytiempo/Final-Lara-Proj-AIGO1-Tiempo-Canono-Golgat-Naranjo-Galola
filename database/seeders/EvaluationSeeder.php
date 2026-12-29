<?php

namespace Database\Seeders;

use App\Models\Evaluation;
use App\Models\Event;
use Illuminate\Database\Seeder;

class EvaluationSeeder extends Seeder
{
    public function run(): void
    {
        $eventIds = Event::pluck('event_ID');
        if ($eventIds->isEmpty()) {
            $this->command?->warn('EvaluationSeeder skipped: create events before seeding evaluations.');
            return;
        }

        $names = ['Alex Santos', 'Jamie Cruz', 'Taylor Reyes', 'Morgan Garcia', 'Riley Dela Cruz', 'Casey Mendoza', 'Jordan Flores', 'Avery Ramos', 'Cameron Lim', 'Skyler Torres'];
        foreach ($names as $index => $name) {
            $data = [
                'event_ID' => $eventIds[$index % $eventIds->count()],
                'respondent_name' => $name,
                'comments' => $index % 2 === 0 ? 'The event was helpful and well-organized.' : null,
            ];
            for ($q = 1; $q <= 12; $q++) $data['q'.$q] = 3 + (($index + $q) % 3);
            Evaluation::create($data);
        }
    }
}
