<?php

namespace Database\Seeders;

use App\Models\Resident;
use Illuminate\Database\Seeder;

class ResidentSeeder extends Seeder
{
    public function run(): void
    {
        $residents = [
            ['full_name' => 'Maria Clara Santos', 'contact_number' => '09171234561', 'address' => 'Purok 1, Barangay Ampayon', 'status' => 'Active'],
            ['full_name' => 'Juan Dela Cruz', 'contact_number' => '09171234562', 'address' => 'Purok 2, Barangay Ampayon', 'status' => 'Active'],
            ['full_name' => 'Jose Rizalino', 'contact_number' => '09171234563', 'address' => 'Purok 3, Barangay Libertad', 'status' => 'Active'],
            ['full_name' => 'Ana Reyes', 'contact_number' => '09171234564', 'address' => 'Purok 4, Barangay Ampayon', 'status' => 'Active'],
            ['full_name' => 'Pedro Penduko', 'contact_number' => '09171234565', 'address' => 'Purok 5, Barangay Baan', 'status' => 'Inactive'],
            ['full_name' => 'Elena Gomez', 'contact_number' => '09171234566', 'address' => 'Purok 1, Barangay Libertad', 'status' => 'Active'],
            ['full_name' => 'Marco Polo', 'contact_number' => '09171234567', 'address' => 'Purok 2, Barangay Baan', 'status' => 'Active'],
            ['full_name' => 'Liza Soberano', 'contact_number' => '09171234568', 'address' => 'Purok 3, Barangay Ampayon', 'status' => 'Active'],
            ['full_name' => 'Carlo Mendoza', 'contact_number' => '09171234569', 'address' => 'Purok 4, Barangay Libertad', 'status' => 'Inactive'],
            ['full_name' => 'Sofia Villanueva', 'contact_number' => '09171234570', 'address' => 'Purok 5, Barangay Ampayon', 'status' => 'Active'],
        ];

        foreach ($residents as $resident) {
            Resident::create($resident);
        }
    }
}