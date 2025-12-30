<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Database\Seeders\RFIDSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seeder User (opsional)
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // 🔥 PANGGIL RFIDSeeder
        $this->call(RFIDSeeder::class);
    }
}
