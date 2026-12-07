<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration{public function up(){Schema::table('orders',function(Blueprint $t){$t->string('payment_method')->default('Cash on Delivery')->after('status');});}public function down(){Schema::table('orders',function(Blueprint $t){$t->dropColumn('payment_method');});}};
