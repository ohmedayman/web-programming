<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Work', 'Personal', 'Study'];

        foreach ($categories as $categoryName) {
            Category::create(['name' => $categoryName]);
        }

        Task::factory(20)->create();
    }
}
