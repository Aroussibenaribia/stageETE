<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LawyerAvailabilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lawyer = \App\Models\User::where('role', 'avocat')->first();

        if ($lawyer) {
            $date = now()->startOfWeek();
            for ($i = 0; $i < 5; $i++) { // 5 days from Monday
                \App\Models\LawyerAvailability::create([
                    'lawyer_id' => $lawyer->id,
                    'date' => $date->copy()->addDays($i),
                    'start_time' => '09:00:00',
                    'end_time' => '12:00:00',
                    'is_booked' => false,
                ]);
                \App\Models\LawyerAvailability::create([
                    'lawyer_id' => $lawyer->id,
                    'date' => $date->copy()->addDays($i),
                    'start_time' => '14:00:00',
                    'end_time' => '18:00:00',
                    'is_booked' => false,
                ]);
            }
        }
    }
}
