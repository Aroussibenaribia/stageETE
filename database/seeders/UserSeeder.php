<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Maître Dupont',
            'email' => 'avocat@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'telephone' => '0123456789',
            'role' => 'avocat',
        ]);
    }
}
