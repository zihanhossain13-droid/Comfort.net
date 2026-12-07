<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('content_items', function (Blueprint $t) {
            $t->id();
            $t->string('list')->index();      // categories | features | popular | videos | brand_sections | brand_products | footer_* | social_*
            $t->string('title')->nullable();
            $t->text('text')->nullable();
            $t->string('image')->nullable();
            $t->string('link')->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        // Default items = the blocks that used to be hard-coded in the HTML.
        $items = json_decode(<<<'JSON'
[
 {
  "list": "categories",
  "title": "FOAM",
  "text": null,
  "image": "images/comfort-gold-plus.webp",
  "link": "product/all-products.html?category=comfort-foam",
  "sort_order": 1
 },
 {
  "list": "categories",
  "title": "MEMORY FOAM PRODUCTS",
  "text": null,
  "image": "images/contour-memory-pillow.webp",
  "link": "product/all-products.html?category=comfort-foam",
  "sort_order": 2
 },
 {
  "list": "categories",
  "title": "MATTRESS",
  "text": null,
  "image": "images/matress-protector.webp",
  "link": "product/all-products.html?category=mattress",
  "sort_order": 3
 },
 {
  "list": "categories",
  "title": "PILLOW & CUSHIONS",
  "text": null,
  "image": "images/executive-pillows.webp",
  "link": "product/all-products.html?category=aram",
  "sort_order": 4
 },
 {
  "list": "categories",
  "title": "DUVETS & QUILTS",
  "text": null,
  "image": "images/duvet.webp",
  "link": "product/all-products.html?category=sleep-time",
  "sort_order": 5
 },
 {
  "list": "categories",
  "title": "BEDDING ACCESSORIES",
  "text": null,
  "image": "images/toshok.webp",
  "link": "product/all-products.html?category=sleep-time",
  "sort_order": 6
 },
 {
  "list": "categories",
  "title": "TRAVEL PILLOW",
  "text": null,
  "image": "images/travel-pillow.webp",
  "link": "product/all-products.html?category=aram",
  "sort_order": 7
 },
 {
  "list": "categories",
  "title": "MOTHER & BABY",
  "text": null,
  "image": "images/pregnancy-pillow.webp",
  "link": "product/all-products.html?category=sleep-time",
  "sort_order": 8
 },
 {
  "list": "features",
  "title": "FAST & FREE SHIPPING",
  "text": "Free shipping to 64 Districts and most of Dhaka City with all Bangladesh.",
  "image": "images/cash-on-delivery.png",
  "link": null,
  "sort_order": 1
 },
 {
  "list": "features",
  "title": "GENEROUS RETURN POLICY",
  "text": "Our goal is to make you happy to the best of our ability. Terms and Conditions Apply**",
  "image": "images/give-money.png",
  "link": null,
  "sort_order": 2
 },
 {
  "list": "features",
  "title": "10-YEAR WARRANTY",
  "text": "All foam, mattresses, aram include a 10 years warranty for material and workmanship.",
  "image": "images/protection.png",
  "link": null,
  "sort_order": 3
 },
 {
  "list": "features",
  "title": "CUSTOM SIZING",
  "text": "All mattress are made to your chosen size and height.",
  "image": "images/hand_ruler.png",
  "link": null,
  "sort_order": 4
 },
 {
  "list": "features",
  "title": "OFFER & GIFTS",
  "text": "Available all year round",
  "image": "images/gift-card.png",
  "link": null,
  "sort_order": 5
 },
 {
  "list": "popular",
  "title": "LUXURY DUVET - EXCLUSIVE",
  "text": null,
  "image": "images/a-07_ex_84x60__282_29_500x500.webp",
  "link": "pages/luxury-duvet-exclusive.html",
  "sort_order": 1
 },
 {
  "list": "popular",
  "title": "AEROLATEX SOFT LATEX LAYER MATTRESS",
  "text": null,
  "image": "images/aerolatex-thumbnail-687b8d5da8408_500x500.webp",
  "link": "pages/aerolatex-soft-latex-layer-mattress.html",
  "sort_order": 2
 },
 {
  "list": "popular",
  "title": "ARAM COMFORTER",
  "text": null,
  "image": "images/aram-comforter-0000s-0001-acf37-1-6919b399321ef_500x500.webp",
  "link": "pages/aram-comforter.html",
  "sort_order": 3
 },
 {
  "list": "popular",
  "title": "ORTHO CARE MATTRESS",
  "text": null,
  "image": "images/orthocaremattress-6707a8523ec5f_500x500.webp",
  "link": "pages/ortho-care-hard-cotton-felt-mattress.html",
  "sort_order": 4
 },
 {
  "list": "popular",
  "title": "ORTHOPEDIC CONTOUR MEMORY FOAM PILLOW",
  "text": null,
  "image": "images/contour-memory-pillow-18-2-2020-0_165x165.webp",
  "link": "pages/orthopedic-contour-memory-foam-pillow.html",
  "sort_order": 5
 },
 {
  "list": "popular",
  "title": "LUXURY HOTEL MICRO FIBER HEAD PILLOW",
  "text": null,
  "image": "images/premium-micro-fiber-67750ad338478_500x500.webp",
  "link": "pages/premium-micro-fiber-head-pillow.html",
  "sort_order": 6
 },
 {
  "list": "popular",
  "title": "PRESTIGE MATTRESS",
  "text": null,
  "image": "images/prestigemattress-6707a857426ac_500x500.webp",
  "link": "pages/prestige-memory-foam-spring-mattress.html",
  "sort_order": 7
 },
 {
  "list": "popular",
  "title": "MEDIPAD - REUSABLE WATERPROOF PAD",
  "text": null,
  "image": "images/medipad-pathsa-ezgif.com-png-to-webp-converter_500x500.webp",
  "link": "pages/medipad-urine-mat-reusable-waterproof-bed-pads-with-non-slip-back-for-elder-adult-kids-women.html",
  "sort_order": 8
 },
 {
  "list": "popular",
  "title": "NECK PILLOW - REGULAR",
  "text": null,
  "image": "images/smalll-neck-pillow-18-2-2020-g2_500x500.webp",
  "link": "pages/neck-pillow-regular.html",
  "sort_order": 9
 },
 {
  "list": "popular",
  "title": "COOLGEL CONTOUR MEMORY FOAM PILLOW",
  "text": null,
  "image": "images/gel-memory-foam-contour-pillow-7-7-2020-4_500x500.webp",
  "link": "pages/coolgel-contour-memory-foam-pillow-20x14.html",
  "sort_order": 10
 },
 {
  "list": "popular",
  "title": "FIBER HEAD PILLOW",
  "text": null,
  "image": "images/fiber-pillow-4-3-2020_500x500.webp",
  "link": "pages/fiber-head-pillow.html",
  "sort_order": 11
 },
 {
  "list": "popular",
  "title": "SIDE PILLOW BOLSTER",
  "text": null,
  "image": "images/bolster_500x500.webp",
  "link": "pages/side-pillow-bolster.html",
  "sort_order": 12
 },
 {
  "list": "popular",
  "title": "ARAM FIBER CUSHION",
  "text": null,
  "image": "images/aram-fiber-cushion2_500x500.webp",
  "link": "pages/aram-fiber-cushion-1.html",
  "sort_order": 13
 },
 {
  "list": "popular",
  "title": "HEART SHAPE VALENTINE PILLOW",
  "text": null,
  "image": "images/heart-shape-pillow-282-29_500x500.webp",
  "link": "pages/heart-shape-valentine-pillow.html",
  "sort_order": 14
 },
 {
  "list": "popular",
  "title": "EXECUTIVE FIBER CUSHION",
  "text": null,
  "image": "images/executive-cushon-282-29_500x500.webp",
  "link": "product/all-products.html",
  "sort_order": 15
 },
 {
  "list": "popular",
  "title": "TRAVEL PILLOW",
  "text": null,
  "image": "images/travel-pillow-282-29_500x500.webp",
  "link": "pages/travel-pillow.html",
  "sort_order": 16
 },
 {
  "list": "videos",
  "title": "Comport Foam",
  "text": null,
  "image": "images/a2-1_600x400.webp",
  "link": "https://www.youtube.com/watch?v=jlfKlxdG7go",
  "sort_order": 1
 },
 {
  "list": "videos",
  "title": "Aram",
  "text": null,
  "image": "images/a3-1_600x400.webp",
  "link": "https://www.youtube.com/watch?v=JZwZ_mLZT-U",
  "sort_order": 2
 },
 {
  "list": "videos",
  "title": "Comfort Mattress",
  "text": null,
  "image": "images/a1-1_600x400.webp",
  "link": "https://www.youtube.com/watch?v=gEMWxZhGs7w",
  "sort_order": 3
 },
 {
  "list": "videos",
  "title": "Sleep Time",
  "text": null,
  "image": "images/sleeptime_600x400.webp",
  "link": "https://www.youtube.com/watch?v=BL3Ca0C449A",
  "sort_order": 4
 },
 {
  "list": "brand_sections",
  "title": "EXPLORE COMFORT FOAM BRAND PRODUCTS",
  "text": null,
  "image": "images/all-product-img-6.webp",
  "link": "comfort-foam",
  "sort_order": 1
 },
 {
  "list": "brand_sections",
  "title": "EXPLORE COMFORT MATTRESS BRAND PRODUCTS",
  "text": null,
  "image": "images/logo.jpg",
  "link": "mattress",
  "sort_order": 2
 },
 {
  "list": "brand_sections",
  "title": "EXPLORE ARAM BRAND PRODUCTS",
  "text": null,
  "image": "images/aram-comforter-0001s-0000-acf38-2-6919b39ba2030_600x400.webp",
  "link": "aram",
  "sort_order": 3
 },
 {
  "list": "brand_sections",
  "title": "EXPLORE SLEEP TIME BRAND PRODUCTS",
  "text": null,
  "image": "images/sleep-time-logo_600x400.webp",
  "link": "sleep-time",
  "sort_order": 4
 },
 {
  "list": "footer_about",
  "title": "History",
  "text": null,
  "image": null,
  "link": "#",
  "sort_order": 1
 },
 {
  "list": "footer_about",
  "title": "Brand of Trust",
  "text": null,
  "image": null,
  "link": "#",
  "sort_order": 2
 },
 {
  "list": "footer_about",
  "title": "Why Shop With Us",
  "text": null,
  "image": null,
  "link": "#",
  "sort_order": 3
 },
 {
  "list": "footer_about",
  "title": "Privacy Policy",
  "text": null,
  "image": null,
  "link": "#",
  "sort_order": 4
 },
 {
  "list": "footer_service",
  "title": "Home",
  "text": null,
  "image": null,
  "link": "index.html",
  "sort_order": 1
 },
 {
  "list": "footer_service",
  "title": "About",
  "text": null,
  "image": null,
  "link": "pages/about-us.html",
  "sort_order": 2
 },
 {
  "list": "footer_service",
  "title": "Products",
  "text": null,
  "image": null,
  "link": "product/all-products.html",
  "sort_order": 3
 },
 {
  "list": "footer_service",
  "title": "Contact",
  "text": null,
  "image": null,
  "link": "pages/contact-us.html",
  "sort_order": 4
 },
 {
  "list": "footer_help",
  "title": "Payment",
  "text": null,
  "image": null,
  "link": "#",
  "sort_order": 1
 },
 {
  "list": "footer_help",
  "title": "Shipping",
  "text": null,
  "image": null,
  "link": "#",
  "sort_order": 2
 },
 {
  "list": "footer_help",
  "title": "FAQ",
  "text": null,
  "image": null,
  "link": "#",
  "sort_order": 3
 },
 {
  "list": "social_comfort",
  "title": "facebook",
  "text": null,
  "image": null,
  "link": "#",
  "sort_order": 1
 },
 {
  "list": "social_comfort",
  "title": "instagram",
  "text": null,
  "image": null,
  "link": "#",
  "sort_order": 2
 },
 {
  "list": "social_comfort",
  "title": "youtube",
  "text": null,
  "image": null,
  "link": "#",
  "sort_order": 3
 },
 {
  "list": "social_comfort",
  "title": "linkedin",
  "text": null,
  "image": null,
  "link": "#",
  "sort_order": 4
 },
 {
  "list": "social_sleeptime",
  "title": "facebook",
  "text": null,
  "image": null,
  "link": "https://www.facebook.com/SleepTime",
  "sort_order": 1
 },
 {
  "list": "social_sleeptime",
  "title": "instagram",
  "text": null,
  "image": null,
  "link": "https://www.instagram.com/sleeptimebd",
  "sort_order": 2
 },
 {
  "list": "social_sleeptime",
  "title": "youtube",
  "text": null,
  "image": null,
  "link": "https://www.youtube.com/@sleeptimebd",
  "sort_order": 3
 },
 {
  "list": "social_sleeptime",
  "title": "twitter",
  "text": null,
  "image": null,
  "link": "https://www.twitter.com/SleepTimeBD",
  "sort_order": 4
 },
 {
  "list": "social_sleeptime",
  "title": "linkedin",
  "text": null,
  "image": null,
  "link": "http://www.linkedin.com/company/sleeptime",
  "sort_order": 5
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "comfort-foam",
  "image": null,
  "link": "travel-bed",
  "sort_order": 1
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "comfort-foam",
  "image": null,
  "link": "folding-foam-mattress",
  "sort_order": 2
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "comfort-foam",
  "image": null,
  "link": "comfort-foam-sofa-foam-set-gold-plus",
  "sort_order": 3
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "comfort-foam",
  "image": null,
  "link": "comfort-sofa-foam-set-comfort-hd",
  "sort_order": 4
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "comfort-foam",
  "image": null,
  "link": "comfort-sofa-foam-set-rubber-gold",
  "sort_order": 5
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "comfort-foam",
  "image": null,
  "link": "comfort-sofa-foam-set-3d-gold",
  "sort_order": 6
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "comfort-foam",
  "image": null,
  "link": "comfort-sofa-foam-set-comfort2026",
  "sort_order": 7
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "comfort-foam",
  "image": null,
  "link": "comfort-sofa-foam-set-super",
  "sort_order": 8
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "mattress",
  "image": null,
  "link": "elegance-euro-top-mattress",
  "sort_order": 1
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "mattress",
  "image": null,
  "link": "spring-fairy-spring-mattress-regular",
  "sort_order": 2
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "mattress",
  "image": null,
  "link": "spring-fairy-spring-mattress-exclusive",
  "sort_order": 3
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "mattress",
  "image": null,
  "link": "ortho-care-hard-cotton-felt-mattress",
  "sort_order": 4
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "mattress",
  "image": null,
  "link": "ortho-solid-hard-rebonded-foam-mattress",
  "sort_order": 5
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "mattress",
  "image": null,
  "link": "standard-rebonded-foam-mattress",
  "sort_order": 6
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "mattress",
  "image": null,
  "link": "ortho-gold-mattress",
  "sort_order": 7
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "aram",
  "image": null,
  "link": "ortho-plus-economy-felt-mattress",
  "sort_order": 1
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "aram",
  "image": null,
  "link": "aram-flexi-economy-regular-mattress",
  "sort_order": 2
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "aram",
  "image": null,
  "link": "aram-relax-mattress",
  "sort_order": 3
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "aram",
  "image": null,
  "link": "aram-relax-head-pillow-with-cover",
  "sort_order": 4
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "aram",
  "image": null,
  "link": "aram-side-pillow-bolster",
  "sort_order": 5
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "aram",
  "image": null,
  "link": "aram-organic-cotton-head-pillow",
  "sort_order": 6
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "aram",
  "image": null,
  "link": "aram-fiber-head-pillow",
  "sort_order": 7
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "aram",
  "image": null,
  "link": "aram-fiber-cushion",
  "sort_order": 8
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "sleep-time",
  "image": null,
  "link": "neck-pillow-regular",
  "sort_order": 1
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "sleep-time",
  "image": null,
  "link": "fiber-head-pillow",
  "sort_order": 2
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "sleep-time",
  "image": null,
  "link": "side-pillow-bolster",
  "sort_order": 3
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "sleep-time",
  "image": null,
  "link": "heart-shape-valentine-pillow",
  "sort_order": 4
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "sleep-time",
  "image": null,
  "link": "aerolatex-soft-latex-layer-mattress",
  "sort_order": 5
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "sleep-time",
  "image": null,
  "link": "executive-head-pillow",
  "sort_order": 6
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "sleep-time",
  "image": null,
  "link": "neck-pillow-large",
  "sort_order": 7
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "sleep-time",
  "image": null,
  "link": "dream-plus-memory-foam-mattress",
  "sort_order": 8
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "all",
  "image": null,
  "link": "elegance-euro-top-mattress",
  "sort_order": 1
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "all",
  "image": null,
  "link": "neck-pillow-regular",
  "sort_order": 2
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "all",
  "image": null,
  "link": "fiber-head-pillow",
  "sort_order": 3
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "all",
  "image": null,
  "link": "side-pillow-bolster",
  "sort_order": 4
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "all",
  "image": null,
  "link": "heart-shape-valentine-pillow",
  "sort_order": 5
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "all",
  "image": null,
  "link": "aerolatex-soft-latex-layer-mattress",
  "sort_order": 6
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "all",
  "image": null,
  "link": "spring-fairy-spring-mattress-regular",
  "sort_order": 7
 },
 {
  "list": "brand_products",
  "title": null,
  "text": "all",
  "image": null,
  "link": "executive-head-pillow",
  "sort_order": 8
 }
]
JSON, true);
        $now = now();
        foreach ($items as $i) {
            DB::table('content_items')->insert($i + ['is_active' => 1, 'created_at' => $now, 'updated_at' => $now]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('content_items');
    }
};
