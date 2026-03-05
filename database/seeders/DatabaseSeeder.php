<?php

namespace Database\Seeders;

use App\Models\Category;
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

        User::firstOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Admin User',
            'password' => 'password',
            'is_admin' => true,
        ]);

        User::firstOrCreate([
            'email' => 'test@example.com',
        ], [
            'name' => 'Test User',
            'password' => 'password',
        ]);
        
        Category::firstOrCreate(['name' => 'Todo']);
        Category::firstOrCreate(['name' => 'InProgress']);
        Category::firstOrCreate(['name' => 'Testing']);
        Category::firstOrCreate(['name' => 'Done']);
        Category::firstOrCreate(['name' => 'Pending']);
    }
}
