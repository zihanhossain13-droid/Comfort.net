<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(){if(!Schema::hasColumn("orders","user_id")){Schema::table("orders",function(Blueprint $t){$t->foreignId("user_id")->nullable()->after("id")->constrained()->nullOnDelete();});}}
 public function down(){if(Schema::hasColumn("orders","user_id")){Schema::table("orders",function(Blueprint $t){$t->dropForeign(["user_id"]);$t->dropColumn("user_id");});}}
};
