<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['category_name' => 'Historical Heritage', 'category_slug' => 'historical-heritage', 'icon' => 'bi-bank'],
            ['category_name' => 'Natural Landscape', 'category_slug' => 'natural-landscape', 'icon' => 'bi-tree'],
            ['category_name' => 'Urban Experience', 'category_slug' => 'urban-experience', 'icon' => 'bi-buildings'],
            ['category_name' => 'Coastal & Islands', 'category_slug' => 'coastal-islands', 'icon' => 'bi-water'],
            ['category_name' => 'Spiritual & Cultural', 'category_slug' => 'spiritual-cultural', 'icon' => 'bi-stars'],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['category_slug' => $category['category_slug']],
                $category
            );
        }
    }
}
