<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    private array $defaultSlides = [
        [
            'title' => 'Comfort Foam Mattress Aram One',
            'image' => 'images/af-slider-new-04.webp',
            'sort_order' => 1,
        ],
        [
            'title' => 'Comfort Foam Mattress Aram Two',
            'image' => 'images/af-slider-new-06.webp',
            'sort_order' => 2,
        ],
        [
            'title' => 'Mattress Aram Three',
            'image' => 'images/af-slider-new-02.webp',
            'sort_order' => 3,
        ],
        [
            'title' => 'Sleeptime',
            'image' => 'images/af-slider-new-03.webp',
            'sort_order' => 4,
        ],
        [
            'title' => 'Aram',
            'image' => 'images/af-slider-new-01.webp',
            'sort_order' => 5,
        ],
        [
            'title' => 'Foam',
            'image' => 'images/af-slider-new-05.webp',
            'sort_order' => 6,
        ],
    ];

    public function up(): void
    {
        DB::table('hero_slides')
            ->whereIn('image', array_column($this->defaultSlides, 'image'))
            ->delete();
    }

    public function down(): void
    {
        $now = now();

        foreach ($this->defaultSlides as $slide) {
            DB::table('hero_slides')->insertOrIgnore($slide + [
                'link' => null,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
};
