<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::updateOrCreate(
            ['email' => 'Uasmiaharmiati@example.com'],
            [
                'name' => 'Mia Harmiati',
                'username' => 'Uasmiaharmiati',
                'password' => Hash::make('241011750057'),
                'email_verified_at' => now(),
                'remember_token' => Str::random(10),
            ]
        );

    
    }
}
