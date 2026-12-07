<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Parent category
        $comfort = Category::updateOrCreate(
            ['slug' => 'comfort'],
            [
                'name' => 'COMFORT',
                'parent_id' => null,
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        // COMFORT child categories
        $children = [
            [
                'name' => 'Comfort Foam',
                'slug' => 'comfort-foam',
                'sort_order' => 1,
            ],
            [
                'name' => 'Mattress',
                'slug' => 'mattress',
                'sort_order' => 2,
            ],
            [
                'name' => 'Aram',
                'slug' => 'aram',
                'sort_order' => 3,
            ],
            [
                'name' => 'Sleep Time',
                'slug' => 'sleep-time',
                'sort_order' => 4,
            ],
        ];

        foreach ($children as $child) {
            Category::updateOrCreate(
                ['slug' => $child['slug']],
                [
                    'name' => $child['name'],
                    'parent_id' => $comfort->id,
                    'sort_order' => $child['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}