<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('menu_items', function (Blueprint $t) {
            $t->id();
            $t->string('menu')->index();          // foam | mattress | pillow | duvet
            $t->unsignedBigInteger('product_id')->nullable();
            $t->string('title');
            $t->string('image')->nullable();
            $t->string('link')->nullable();
            $t->decimal('price', 12, 2)->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        // Default items = the ones that were hard-coded in the navbar mega menus.
        $items = json_decode(<<<'JSON'
[
 {
  "menu": "foam",
  "product_id": null,
  "title": "COMFORT Sofa Foam Set - Gold Plus",
  "image": "images/logo.jpg",
  "link": "pages/comfort-foam-sofa-foam-set-gold-plus.html",
  "price": 135.0,
  "sort_order": 1,
  "is_active": 1
 },
 {
  "menu": "foam",
  "product_id": null,
  "title": "COMFORT Sofa Foam Set - COMPORT HD",
  "image": "images/logo.jpg",
  "link": "pages/comfort.html",
  "price": 135.0,
  "sort_order": 2,
  "is_active": 1
 },
 {
  "menu": "foam",
  "product_id": null,
  "title": "COMFORT FOAM Sofa Foam Set - Rubber Gold",
  "image": "images/logo.jpg",
  "link": "pages/rubbergold.html",
  "price": 135.0,
  "sort_order": 3,
  "is_active": 1
 },
 {
  "menu": "foam",
  "product_id": null,
  "title": "COMFORT Sofa Foam Set - 3D Gold",
  "image": "images/logo.jpg",
  "link": "pages/3dgold.html",
  "price": 135.0,
  "sort_order": 4,
  "is_active": 1
 },
 {
  "menu": "foam",
  "product_id": null,
  "title": "COMFORT Sofa Foam Set - COMFORT 2000",
  "image": "images/aram-comforter-0001s-0000-acf38-2-6919b39ba2030_600x400.webp",
  "link": "pages/comfort2050.html",
  "price": 135.0,
  "sort_order": 5,
  "is_active": 1
 },
 {
  "menu": "foam",
  "product_id": null,
  "title": "COMFORT Sofa Foam Set - COMFORT 1982",
  "image": "images/1982_200x200.webp",
  "link": "pages/comfort2128.html",
  "price": 135.0,
  "sort_order": 6,
  "is_active": 1
 },
 {
  "menu": "mattress",
  "product_id": null,
  "title": "ORTHO CARE - HARD COTTON FELT MATTRESS",
  "image": "images/orthocare-thumbnail-687b8d7055424_200x200.webp",
  "link": "pages/ortho-care-hard-cotton-felt-mattress.html",
  "price": 135.0,
  "sort_order": 1,
  "is_active": 1
 },
 {
  "menu": "mattress",
  "product_id": null,
  "title": "ORTHO PLUS - ECONOMY FELT MATTRESS",
  "image": "images/ortho-plus-thumbnail-687b8d6acbb30_200x200.webp",
  "link": "pages/ortho-plus-economy-felt-mattress.html",
  "price": 135.0,
  "sort_order": 2,
  "is_active": 1
 },
 {
  "menu": "mattress",
  "product_id": null,
  "title": "ORTHO SOLID - HARD REBONDED FOAM MATTRESS",
  "image": "images/ortho-solid-thumbnail-687b8d6fa2da9_200x200.webp",
  "link": "pages/ortho-solid-mattress.html",
  "price": 135.0,
  "sort_order": 3,
  "is_active": 1
 },
 {
  "menu": "mattress",
  "product_id": null,
  "title": "ORTHO GOLD MATTRESS",
  "image": "images/1-0000-layer-8_200x200.webp",
  "link": "pages/orthogoldmattresssingle.html",
  "price": 135.0,
  "sort_order": 4,
  "is_active": 1
 },
 {
  "menu": "mattress",
  "product_id": null,
  "title": "ELEGANCE - EURO TOP MATTRESS",
  "image": "images/elegance-thumbnail-687b8d650608e_200x200.webp",
  "link": "pages/elegance-euro-top-mattress.html",
  "price": 135.0,
  "sort_order": 5,
  "is_active": 1
 },
 {
  "menu": "mattress",
  "product_id": null,
  "title": "ARAM FLEXI - ECONOMY REGULAR MATTRESS",
  "image": "images/flexi-thumbnail-687b8d6a919f5_200x200.webp",
  "link": "pages/aram-flexi-mattress.html",
  "price": 135.0,
  "sort_order": 6,
  "is_active": 1
 },
 {
  "menu": "pillow",
  "product_id": null,
  "title": "ARAM Relax Head Pillow With Cover",
  "image": "images/aram-relax1_200x200.webp",
  "link": "pages/aramrelaxpillow.html",
  "price": 135.0,
  "sort_order": 1,
  "is_active": 1
 },
 {
  "menu": "pillow",
  "product_id": null,
  "title": "ARAM Side Pillow Bolster",
  "image": "images/aram-bolster-38x32_200x200.webp",
  "link": "pages/arambolster.html",
  "price": 135.0,
  "sort_order": 2,
  "is_active": 1
 },
 {
  "menu": "pillow",
  "product_id": null,
  "title": "ARAM Organic Cotton Head Pillow",
  "image": "images/aram-organic-67767e40b99a3_200x200.webp",
  "link": "pages/aramorganicpillow.html",
  "price": 135.0,
  "sort_order": 3,
  "is_active": 1
 },
 {
  "menu": "pillow",
  "product_id": null,
  "title": "ARAM Fiber Head Pillow",
  "image": "images/aram-head-pillow-67767e446ace1_200x200.webp",
  "link": "pages/aramheadpillow.html",
  "price": 135.0,
  "sort_order": 4,
  "is_active": 1
 },
 {
  "menu": "pillow",
  "product_id": null,
  "title": "ARAM Fiber Cushion",
  "image": "images/aram-fiber-cushion2_200x200.webp",
  "link": "pages/aram-fiber-cushion-1.html",
  "price": 135.0,
  "sort_order": 5,
  "is_active": 1
 },
 {
  "menu": "pillow",
  "product_id": null,
  "title": "ARAM Foam Cushion - 5pc Set",
  "image": "images/aram-foam-cushion_200x200.webp",
  "link": "pages/aramfoamcushion.html",
  "price": 135.0,
  "sort_order": 6,
  "is_active": 1
 },
 {
  "menu": "duvet",
  "product_id": null,
  "title": "Bed Quilt - এসি কাঁথা",
  "image": "images/bed_quilt__285_29_200x200.webp",
  "link": "pages/bed-quilt.html",
  "price": 135.0,
  "sort_order": 1,
  "is_active": 1
 },
 {
  "menu": "duvet",
  "product_id": null,
  "title": "Luxury Duvet",
  "image": "images/duvet-white-1-65dd6e0395bd9_200x200.webp",
  "link": "pages/luxury-duvet.html",
  "price": 135.0,
  "sort_order": 2,
  "is_active": 1
 },
 {
  "menu": "duvet",
  "product_id": null,
  "title": "Luxury Duvet - Exclusive",
  "image": "images/a-07_ex_84x60__282_29_200x200.webp",
  "link": "pages/luxury-duvet-exclusive.html",
  "price": 135.0,
  "sort_order": 3,
  "is_active": 1
 },
 {
  "menu": "duvet",
  "product_id": null,
  "title": "ARAM Comforter",
  "image": "images/aram-comforter-0000s-0001-acf37-1-6919b399321ef_200x200.webp",
  "link": "pages/aram-comforter.html",
  "price": 135.0,
  "sort_order": 4,
  "is_active": 1
 },
 {
  "menu": "duvet",
  "product_id": null,
  "title": "Baby Natural Kantha",
  "image": "images/baby-natural-kantha-3-674bebe2e3955_200x200.webp",
  "link": "pages/baby-natural-kantha.html",
  "price": 135.0,
  "sort_order": 5,
  "is_active": 1
 },
 {
  "menu": "duvet",
  "product_id": null,
  "title": "Luxury Duvet - Multicolor",
  "image": "images/for-web-exclusive-regular-duvet-68b041341c2fe_200x200.webp",
  "link": "pages/luxury-duvet-multicolor.html",
  "price": 135.0,
  "sort_order": 6,
  "is_active": 1
 }
]
JSON, true);
        $now = now();
        foreach ($items as $i) {
            DB::table('menu_items')->insert($i + ['created_at' => $now, 'updated_at' => $now]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('menu_items');
    }
};
