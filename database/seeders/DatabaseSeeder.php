<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Category::query()->upsert([
            ['name' => 'General', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Homework', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Deployment', 'created_at' => now(), 'updated_at' => now()],
        ], ['name'], ['updated_at']);

        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
