<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('site_settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
            $t->timestamps();
        });

        // Default values = the text/links/images that used to be hard-coded in the HTML.
        $defaults = json_decode(<<<'JSON'
{
 "logo": "images/logo.jpg",
 "phone": "+8801613615646",
 "phone_display": "+88 01613615646",
 "whatsapp": "+8801613615646",
 "footer_call_text": "Got Question? Call us 08:30 AM - 06:00 PM",
 "footer_about_title": "ABOUT",
 "footer_service_title": "CUSTOMER SERVICE",
 "footer_help_title": "HELP",
 "footer_touch_title": "KEEP IN TOUCH",
 "social_comfort_title": "Comfort:",
 "social_sleeptime_title": "Sleeptime:",
 "copyright_name": "Comfort BD",
 "copyright_suffix": ". All Rights Reserved",
 "float_facebook": "#",
 "home_categories_heading": "EXPLORE CATEGORIES",
 "home_features_heading": "FEATURES & FACILITIES",
 "home_popular_heading": "EXPLORE OUR POPULAR PRODUCTS",
 "home_all_heading": "EXPLORE ALL PRODUCTS",
 "home_all_banner": "images/all-product-img-6.webp",
 "home_videos_heading": "PRODUCT PROMOTIONAL VIDEO'S"
}
JSON, true);
        $now = now();
        foreach ($defaults as $k => $v) {
            DB::table('site_settings')->insert(['key' => $k, 'value' => $v, 'created_at' => $now, 'updated_at' => $now]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('site_settings');
    }
};
