<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Evaluation;

class EvaluationSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {

            Evaluation::create([

                'member_ID' => $i,

                'event_ID' => $i,

                'rating' => rand(3, 5),

                'eval_date' => '2026-12-19',

            ]);

        }
    }
}
