<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(){Schema::create("cart_items", function(Blueprint $t){$t->id();$t->foreignId("user_id")->constrained()->cascadeOnDelete();$t->foreignId("product_id")->constrained()->cascadeOnDelete();$t->unsignedInteger("quantity");$t->timestamps();$t->unique(["user_id","product_id"]);});}
 public function down(){Schema::dropIfExists("cart_items");}
};
