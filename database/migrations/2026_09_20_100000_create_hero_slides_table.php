<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('hero_slides', function (Blueprint $t) {
            $t->id();
            $t->string('title')->nullable();
            $t->string('image');
            $t->string('link')->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

    }

    public function down()
    {
        Schema::dropIfExists('hero_slides');
    }
};
