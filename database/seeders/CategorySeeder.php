<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'uuid' => Str::uuid(),
                'name' => 'Software Development',
                'description' => 'Projects related to software development and programming',
                'is_active' => true,
            ],
            [
                'uuid' => Str::uuid(),
                'name' => 'Marketing',
                'description' => 'Marketing campaigns and promotional activities',
                'is_active' => true,
            ],
            [
                'uuid' => Str::uuid(),
                'name' => 'Research & Development',
                'description' => 'Research and innovation projects',
                'is_active' => true,
            ],
            [
                'uuid' => Str::uuid(),
                'name' => 'Infrastructure',
                'description' => 'IT infrastructure and system maintenance',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
