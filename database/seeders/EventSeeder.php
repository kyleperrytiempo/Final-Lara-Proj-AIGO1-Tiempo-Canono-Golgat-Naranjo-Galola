<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'title' => 'General Assembly',
                'description' => 'Annual gathering for all members and officers.',
                'event_date' => '2026-09-15',
                'location' => 'Main Auditorium',
            ],
            [
                'title' => 'Peer Tutoring',
                'description' => 'Collaborative study and tutoring session led by senior members.',
                'event_date' => '2026-10-05',
                'location' => 'Study Hall',
            ],
            [
                'title' => 'Leadership Training and Workshop',
                'description' => 'Interactive training focused on leadership and team management skills.',
                'event_date' => '2026-10-20',
                'location' => 'Conference Room',
            ],
            [
                'title' => 'Creatives Workshop',
                'description' => 'Hands-on session covering design, content creation, and media.',
                'event_date' => '2026-11-10',
                'location' => 'Media Lab',
            ],
            [
                'title' => 'Clean Up Drive',
                'description' => 'Community service activity focused on campus and local cleanup.',
                'event_date' => '2026-11-28',
                'location' => 'Campus Grounds',
            ],
        ];

        foreach ($events as $event) {
            Event::updateOrCreate(
                ['title' => $event['title']],
                $event
            );
        }
    }
}