<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('content_items')) {
            return;
        }

        // The "All Social Media Videos" page starts with the same videos as the homepage,
        // so it works straight away. After that the admin manages it separately.
        if (DB::table('content_items')->where('list', 'all_videos')->exists()) {
            return;
        }

        $now = now();

        $rows = DB::table('content_items')
            ->where('list', 'videos')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        foreach ($rows as $r) {
            DB::table('content_items')->insert([
                'list' => 'all_videos',
                'title' => $r->title,
                'text' => $r->text,
                'image' => $r->image,
                'link' => $r->link,
                'sort_order' => $r->sort_order,
                'is_active' => $r->is_active,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('content_items')) {
            DB::table('content_items')->where('list', 'all_videos')->delete();
        }
    }
};
