<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'To Do'],
            ['name' => 'In Progress'],
            ['name' => 'Done'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate($category);
        }
    }
}
