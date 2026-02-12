<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'employeeid' => 'GADM0001',
            'username' => 'admin',
            'role' => 'admin',
            'password' => 'password',
        ]);
        User::factory()->create([
            'employeeid' => 'GWRK0001',
            'username' => 'worker',
            'role' => 'worker',
            'password' => 'password',
        ]);
    }
}
