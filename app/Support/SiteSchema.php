<?php
namespace App\Support;

/**
 * Describes everything the admin can edit on the storefront (except products, hero
 * slides and navbar menu products, which have their own dashboard sections).
 * The admin "Site Content" page is generated from this schema.
 */
class SiteSchema {

    /** key => [label, group, type (text|textarea|image|url|number), hint] */
    public const SETTINGS = [
        // ---- Contact & header ----
        'logo'          => ['Website logo', 'Header & contact', 'image', 'Shown in the top menu on every page.'],
        'phone'         => ['Phone number (for call / WhatsApp links)', 'Header & contact', 'text', 'e.g. +8801613615646'],
        'phone_display' => ['Phone number (as displayed)', 'Header & contact', 'text', 'e.g. +88 01613615646'],
        'whatsapp'      => ['WhatsApp number', 'Header & contact', 'text', 'International format, e.g. +8801613615646'],
        'float_facebook'=> ['Floating Facebook button link', 'Header & contact', 'url', ''],
        'contact_title'          => ['Contact page – company name', 'Contact page', 'text', 'e.g. Comfort Foam'],
        'contact_email'          => ['Contact page – email address', 'Contact page', 'text', 'Hidden on the page when empty.'],
        'contact_hours'          => ['Contact page – contact hours', 'Contact page', 'text', 'e.g. 08:30 AM - 06:00 PM. Hidden when empty.'],
        'contact_showroom_title' => ['Contact page – showroom heading', 'Contact page', 'text', 'e.g. SHOW ROOM'],
        'contact_showroom_text'  => ['Contact page – showroom sub text', 'Contact page', 'text', "e.g. let's walk to our showroom"],

        // ---- Footer ----
        'footer_call_text'       => ['Footer "call us" text', 'Footer', 'text', ''],
        'footer_phone'           => ['Footer support phone number', 'Footer', 'text', 'Shown below "Got Question? Call us". Use an international number such as +8801613615646.'],
        'footer_about_title'     => ['Footer column 1 title', 'Footer', 'text', ''],
        'footer_service_title'   => ['Footer column 2 title', 'Footer', 'text', ''],
        'footer_help_title'      => ['Footer column 3 title', 'Footer', 'text', ''],
        'footer_touch_title'     => ['Footer social heading', 'Footer', 'text', ''],
        'social_comfort_title'   => ['Social group 1 label', 'Footer', 'text', ''],
        'social_sleeptime_title' => ['Social group 2 label', 'Footer', 'text', ''],
        'copyright_name'         => ['Copyright brand name', 'Footer', 'text', ''],
        'copyright_suffix'       => ['Copyright ending text', 'Footer', 'text', ''],

        // ---- Homepage ----
        'home_categories_heading' => ['"Categories" heading', 'Homepage', 'text', ''],
        'home_features_heading'   => ['"Features" heading', 'Homepage', 'text', ''],
        'home_popular_heading'    => ['"Popular products" heading', 'Homepage', 'text', ''],
        'home_all_heading'        => ['"All products" heading', 'Homepage', 'text', ''],
        'home_all_banner'         => ['"All products" banner image', 'Homepage', 'image', ''],
        'home_videos_heading'     => ['"Promotional videos" heading', 'Homepage', 'text', ''],
        'popular_mattresses_limit' => ['Popular products to display', 'All Products page', 'number', 'Number of products shown in the Popular Products sidebar (1–24).'],
    ];

    /** list => [label, hint, fields[name => [label, type, options?]]] */
    public const LISTS = [
        'categories' => ['Homepage – Explore Categories', 'Small category tiles under the slider.', [
            'title' => ['Title', 'text'], 'image' => ['Image', 'image'], 'link' => ['Link', 'text'], 'text' => ['Small text', 'text'],
        ]],
        'features' => ['Homepage – Features & Facilities', 'Icon boxes (shipping, returns, ...).', [
            'title' => ['Title', 'text'], 'text' => ['Description', 'textarea'], 'image' => ['Icon image', 'image'],
        ]],
        'popular' => ['Homepage - Popular Products slider', 'The rotating 3D product slider.', [
            'title' => ['Title', 'text'], 'image' => ['Image', 'image'], 'link' => ['Product', 'product'],
        ]],
        'popular_mattresses' => ['All Products page – Popular Products', 'Manage the products shown in the left sidebar. Display count is controlled in All Products page settings.', [
            'title' => ['Title', 'text'], 'image' => ['Image', 'image'], 'link' => ['Product', 'product'],
        ]],
        'new_arrivals' => ['Homepage - New Arrival', 'Manage the New Arrival card shown on the product page.', [
            'title' => ['Title', 'text'], 'image' => ['Image', 'image'], 'link' => ['Product', 'product'],
        ]],
        'brand_sections' => ['Homepage - Brand product sections', 'Banner + heading of each brand block. "Category slug" decides which products are listed (comfort-foam, mattress, aram, sleep-time ...).', [
            'title' => ['Heading', 'text'], 'image' => ['Banner image', 'image'], 'link' => ['Category slug', 'text'],
        ]],
        'brand_products' => ['Homepage – Products in each brand section', 'Pick which products appear in each homepage block ("all" = the "Explore all products" block). Lower order shows first.', [
            'text' => ['Section', 'select', 'brand_sections'], 'link' => ['Product', 'product'],
        ]],
        'videos' => ['Homepage – Promotional videos', 'Upload a thumbnail and a video file, or add a YouTube link.', [
            'title' => ['Title', 'text'], 'image' => ['Thumbnail', 'image'], 'link' => ['YouTube link', 'text'],
        ]],
        'all_videos' => ['All Videos page – Videos', 'Videos shown on the "All Social Media Videos" page. Upload a thumbnail and video file, or add a YouTube link. Lower order shows first.', [
            'title' => ['Title', 'text'], 'image' => ['Thumbnail', 'image'], 'link' => ['YouTube link', 'text'],
        ]],
        'about_page' => ['About Page - Main Content', 'Manage headings and text shown on the About page.', [
            'title' => ['Title / Heading', 'text'],
            'text' => ['Content / Description', 'textarea'],
            'image' => ['Image', 'image'],
        ]],
        'showrooms' => ['Contact page – Showrooms', 'Each row is one showroom card. The map is built automatically from the address. To use an exact Google Maps location, paste its link in "Google Map link" (Google Maps → Share → Embed a map → copy the iframe code; a normal Share link adds an "Open in Google Maps" button). Lower order shows first.', [
            'title' => ['City / Name', 'text'], 'text' => ['Address (also used for the map)', 'textarea'], 'link' => ['Phone (optional, e.g. +8801613615646)', 'text'], 'image' => ['Google Map link (optional)', 'text'],
        ]],
        'footer_about' => ['Footer – column 1 links', '', ['title' => ['Label', 'text'], 'link' => ['Link', 'text']]],
        'footer_service' => ['Footer – column 2 links', '', ['title' => ['Label', 'text'], 'link' => ['Link', 'text']]],
        'footer_help' => ['Footer – column 3 links', '', ['title' => ['Label', 'text'], 'link' => ['Link', 'text']]],
        'social_comfort' => ['Footer – social icons (group 1)', '', [
            'title' => ['Network', 'select', ['facebook', 'instagram', 'youtube', 'twitter', 'linkedin']], 'link' => ['Profile link', 'text'],
        ]],
        'social_sleeptime' => ['Footer – social icons (group 2)', '', [
            'title' => ['Network', 'select', ['facebook', 'instagram', 'youtube', 'twitter', 'linkedin']], 'link' => ['Profile link', 'text'],
        ]],
    ];
}