<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('categories', 'show_in_navbar')) {
            return;
        }

        Schema::table('categories', function (Blueprint $table) {
            $table->boolean('show_in_navbar')->default(false)->after('is_active');
        });

        // Keep the navbar exactly as it is today: mark the first 4 active top-level categories.
        $ids = DB::table('categories')
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(4)
            ->pluck('id');

        if ($ids->isNotEmpty()) {
            DB::table('categories')->whereIn('id', $ids)->update(['show_in_navbar' => true]);
        }
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('show_in_navbar');
        });
    }
};
