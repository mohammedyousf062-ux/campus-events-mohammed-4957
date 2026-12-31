<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (['Sports', 'Workshops', 'Culture'] as $name) {
            $category = Category::create(['name' => $name]);

            for ($i = 1; $i <= 3; $i++) {
                $category->events()->create([
                    'title' => "$name Event $i",
                    'location' => 'Main Hall',
                    'event_date' => now()->addDays($i * 7),
                    'seats' => 30,
                ]);
            }
        }
    }
}