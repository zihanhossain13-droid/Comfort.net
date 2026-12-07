<?php

namespace App\Http\Controllers;

use App\Models\{HeroSlide, MenuItem, SiteSetting, ContentItem, Product};
use App\Support\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class AdminContentController extends Controller
{
    // IMAGE UPLOAD

    public function upload(Request $r)
    {
        $r->validate([
            'image' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp,gif',
                'max:8192',
            ],
        ]);

        return response()->json([
            'message' => 'Image uploaded successfully',
            'path' => ImageUpload::saveToUploads($r->file('image')),
        ]);
    }

  
public function uploadVideo(Request $r)
{
    $data = $r->validate([
        'video' => ['required', 'file', 'mimes:mp4,webm,ogg', 'max:102400'],
    ]);

    $file = $data['video'];

    // Laravel app: /home/comfortfoam/newcomfort
    // Website root: /home/comfortfoam/public_html
    $directory = '/home/comfortfoam/public_html/storage/uploads/videos';

    if (!is_dir($directory)) {
        mkdir($directory, 0775, true);
    }

    if (!is_dir($directory) || !is_writable($directory)) {
        return response()->json([
            'message' => 'Video directory is not writable.',
            'directory' => $directory,
        ], 500);
    }

    $filename = date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . strtolower($file->extension());

    $file->move($directory, $filename);

    return response()->json([
        'message' => 'Video uploaded successfully',
        'path' => 'storage/uploads/videos/' . $filename,
    ]);
}


    // WEBSITE SETTINGS

    public function updateSettings(Request $r)
    {
        $data = $r->validate([
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable'],
        ]);

        DB::transaction(function () use ($data) {
            foreach ($data['settings'] as $key => $value) {
                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => is_array($value) ? json_encode($value) : $value]
                );
            }
        });

        return response()->json([
            'message' => 'Website settings saved successfully.',
        ]);
    }

    // CONTENT ITEMS

    public function storeItem(Request $r)
    {
        $data = $r->validate([
            'list' => ['required', 'string', 'max:190'],
            'title' => ['nullable', 'string', 'max:255'],
            'text' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:2000'],
            'link' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $data['sort_order'] = $data['sort_order']
            ?? ((int) ContentItem::where('list', $data['list'])->max('sort_order') + 1);

        $data['is_active'] = $r->boolean('is_active', true);

        $item = ContentItem::create($data);

        return response()->json([
            'message' => 'Content item added successfully.',
            'item' => $item,
        ], 201);
    }

    public function updateItem(Request $r, ContentItem $contentItem)
    {
        $data = $r->validate([
            'list' => ['sometimes', 'required', 'string', 'max:190'],
            'title' => ['sometimes', 'nullable', 'string', 'max:255'],
            'text' => ['sometimes', 'nullable', 'string'],
            'image' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'link' => ['sometimes', 'nullable', 'string', 'max:500'],
            'sort_order' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $contentItem->update($data);

        return response()->json([
            'message' => 'Content item updated successfully.',
            'item' => $contentItem->fresh(),
        ]);
    }

    public function deleteItem(ContentItem $contentItem)
    {
        $contentItem->delete();

        return response()->json([
            'message' => 'Content item deleted successfully.',
        ]);
    }

    // HERO SLIDES

    private function heroRules(): array
    {
        return [
            'title' => 'nullable|string|max:190',
            'image' => 'required|string|max:500',
            'link' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ];
    }

    public function storeHero(Request $r)
    {
        $data = $r->validate($this->heroRules());

        $data['is_active'] = $r->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order']
            ?? ((int) HeroSlide::max('sort_order') + 1);

        return response()->json([
            'message' => 'Slide added',
            'slide' => HeroSlide::create($data),
        ]);
    }

    public function updateHero(Request $r, HeroSlide $heroSlide)
    {
        $data = $r->validate($this->heroRules());

        $data['is_active'] = $r->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? $heroSlide->sort_order;

        $heroSlide->update($data);

        return response()->json([
            'message' => 'Slide updated',
            'slide' => $heroSlide,
        ]);
    }

    public function deleteHero(HeroSlide $heroSlide)
    {
        $heroSlide->delete();

        return response()->json([
            'message' => 'Slide deleted',
        ]);
    }

    // NAVBAR MEGA-MENU PRODUCTS

    private function menuRules(): array
    {
        return [
            'menu' => [
                'required',
                Rule::in(array_keys(MenuItem::menus())),
            ],
            'product_id' => 'nullable|integer|exists:products,id',
            'title' => 'required|string|max:190',
            'image' => 'nullable|string|max:500',
            'link' => 'nullable|string|max:500',
            'price' => 'nullable|numeric|min:0',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ];
    }

    public function storeMenuItem(Request $r)
    {
        $data = $r->validate($this->menuRules());

        $data['is_active'] = $r->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order']
            ?? ((int) MenuItem::where('menu', $data['menu'])->max('sort_order') + 1);

        return response()->json([
            'message' => 'Menu item added',
            'item' => MenuItem::create($data),
        ]);
    }

    public function storeMultipleMenuItems(Request $r)
    {
        $data = $r->validate([
            'menu' => [
                'required',
                Rule::in(array_keys(MenuItem::menus())),
            ],
            'products' => 'required|array|min:1',
            'products.*' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],
        ]);

        $menu = $data['menu'];
        $productIds = $data['products'];
        $added = 0;

        DB::transaction(function () use ($menu, $productIds, &$added) {
            $products = Product::whereIn('id', $productIds)->get();

            $existingIds = MenuItem::where('menu', $menu)
                ->whereIn('product_id', $productIds)
                ->pluck('product_id')
                ->all();

            $nextOrder = (int) MenuItem::where('menu', $menu)
                ->max('sort_order') + 1;

            foreach ($products as $product) {
                if (in_array($product->id, $existingIds)) {
                    continue;
                }

                MenuItem::create([
                    'menu' => $menu,
                    'product_id' => $product->id,
                    'title' => $product->name,
                    'image' => $product->image,
                    'link' => '/product/' . $product->slug . '.html',
                    'price' => $product->price ?? null,
                    'sort_order' => $nextOrder++,
                    'is_active' => true,
                ]);

                $added++;
            }
        });

        return response()->json([
            'message' => $added . ' menu items added successfully.',
            'added' => $added,
        ]);
    }

    public function updateMenuItem(Request $r, MenuItem $menuItem)
    {
        $data = $r->validate($this->menuRules());

        $data['is_active'] = $r->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? $menuItem->sort_order;

        $menuItem->update($data);

        return response()->json([
            'message' => 'Menu item updated',
            'item' => $menuItem,
        ]);
    }

    public function deleteMenuItem(MenuItem $menuItem)
    {
        $menuItem->delete();

        return response()->json([
            'message' => 'Menu item deleted',
        ]);
    }
}