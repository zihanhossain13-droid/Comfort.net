<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('products', function (Blueprint $t) {
            if (!Schema::hasColumn('products', 'sizes'))    $t->string('sizes')->nullable();   // "Large, Double, Single"
            if (!Schema::hasColumn('products', 'benefits')) $t->text('benefits')->nullable();  // one benefit per line
            if (!Schema::hasColumn('products', 'use_to'))   $t->text('use_to')->nullable();    // "House, School, Hotel"
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $t) {
            $t->dropColumn(['sizes', 'benefits', 'use_to']);
        });
    }
};
