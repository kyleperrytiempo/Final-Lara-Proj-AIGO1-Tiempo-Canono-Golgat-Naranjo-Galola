<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['fullname' => 'Maria Clara Santos', 'email' => 'maria@example.com', 'yr_lvl' => '1st Year', 'course' => 'BSIT', 'contact' => '09171234561'],
            ['fullname' => 'Juan Dela Cruz', 'email' => 'juan@example.com', 'yr_lvl' => '2nd Year', 'course' => 'BSCS', 'contact' => '09171234562'],
            ['fullname' => 'Jose Rizalino', 'email' => 'jose@example.com', 'yr_lvl' => '3rd Year', 'course' => 'BSIT', 'contact' => '09171234563'],
            ['fullname' => 'Ana Reyes', 'email' => 'ana@example.com', 'yr_lvl' => '2nd Year', 'course' => 'BSIS', 'contact' => '09171234564'],
            ['fullname' => 'Pedro Penduko', 'email' => 'pedro@example.com', 'yr_lvl' => '4th Year', 'course' => 'BSIT', 'contact' => '09171234565'],
            ['fullname' => 'Elena Gomez', 'email' => 'elena@example.com', 'yr_lvl' => '1st Year', 'course' => 'BSCS', 'contact' => '09171234566'],
            ['fullname' => 'Marco Polo', 'email' => 'marco@example.com', 'yr_lvl' => '3rd Year', 'course' => 'BSIS', 'contact' => '09171234567'],
            ['fullname' => 'Liza Soberano', 'email' => 'liza@example.com', 'yr_lvl' => '2nd Year', 'course' => 'BSIT', 'contact' => '09171234568'],
            ['fullname' => 'Carlo Mendoza', 'email' => 'carlo@example.com', 'yr_lvl' => '4th Year', 'course' => 'BSCS', 'contact' => '09171234569'],
            ['fullname' => 'Sofia Villanueva', 'email' => 'sofia@example.com', 'yr_lvl' => '1st Year', 'course' => 'BSIT', 'contact' => '09171234570'],
        ];

        foreach ($members as $member) {
            Member::create($member);
        }
    }
}