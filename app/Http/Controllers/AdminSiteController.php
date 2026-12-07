<?php
namespace App\Http\Controllers;
use App\Models\{ContentItem, MenuItem, Product, SiteSetting};
use App\Support\SiteSchema;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

/** Admin "Site Content" page: editable texts/images/links and repeatable homepage & footer blocks. */
class AdminSiteController extends Controller {

    public function page() {
        $values = SiteSetting::pluck('value', 'key');
        $settings = [];
        foreach (SiteSchema::SETTINGS as $key => $def) {
            $defaultValue = match ($key) {
                'popular_mattresses_limit' => '4',
                'footer_phone' => $values['phone_display'] ?? $values['phone'] ?? '',
                default => '',
            };
            $settings[$key] = ['key' => $key, 'label' => $def[0], 'group' => $def[1], 'type' => $def[2], 'hint' => $def[3], 'value' => $values[$key] ?? $defaultValue];
        }
       $productOptions = Product::orderBy('name')
    ->get(['slug', 'name', 'image'])
    ->map(fn ($p) => [
        'value' => $p->slug,
        'label' => $p->name,
        'image' => $p->image,
    ])
    ->all();
        $lists = [];
        foreach (SiteSchema::LISTS as $key => $def) {
            $fields = [];
            foreach ($def[2] as $name => $f) {
                $options = $f[1] === 'product' ? $productOptions : ($f[2] ?? []);
                // A select whose options are given as a list key (e.g. 'brand_sections') is filled from the database.
                if ($f[1] === 'select' && is_string($options)) {
                    $options = $this->sectionOptions($options);
                }
                $fields[] = ['name' => $name, 'label' => $f[0], 'type' => $f[1], 'options' => $options];
            }
            $lists[] = ['key' => $key, 'label' => $def[0], 'hint' => $def[1], 'fields' => $fields];
        }
        $items = ContentItem::orderBy('list')->orderBy('sort_order')->orderBy('id')->get();
          $menuItems = MenuItem::orderBy('menu')->orderBy('sort_order')->orderBy('id')->get();
       return view('admin.content', compact(
    'settings',
    'lists',
    'items',
    'menuItems',
    'productOptions'
));
    }

    /**
     * Section choices for "Products in each brand section": every brand section created under
     * "Homepage - Brand product sections" (its category slug), plus "all". Sections already used by
     * saved rows are kept so an existing selection never turns blank.
     */
    private function sectionOptions(string $sourceList): array {
        $options = ContentItem::where('list', $sourceList)
            ->orderBy('sort_order')->orderBy('id')
            ->pluck('link')
            ->map(fn ($v) => trim((string) $v))
            ->filter()
            ->all();
        $options[] = 'all';

        $used = ContentItem::where('list', 'brand_products')->pluck('text')
            ->map(fn ($v) => trim((string) $v))
            ->filter()
            ->all();

        return array_values(array_unique(array_merge($options, $used)));
    }

  

public function saveSettings(Request $r)
{
    $data = $r->validate([
        'settings' => ['required', 'array'],
        'settings.*' => ['nullable', 'string'],
        'settings.popular_mattresses_limit' => [
            'sometimes',
            'nullable',
            'integer',
            'min:1',
            'max:24',
        ],
    ]);

    $allowedSettings = array_keys(SiteSchema::SETTINGS);
    $saved = [];

    DB::transaction(function () use ($data, $allowedSettings, &$saved) {
        foreach ($data['settings'] as $key => $value) {

            if (!in_array($key, $allowedSettings, true)) {
                continue;
            }

            $setting = SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value ?? '']
            );

            $saved[$key] = $setting->value;
        }
    });

    return response()->json([
        'success' => true,
        'message' => 'Website settings saved successfully.',
        'saved_count' => count($saved),
        'saved_keys' => array_keys($saved),
    ]);
}



    private function itemRules(): array {
        return [
            'list' => ['required', Rule::in(array_keys(SiteSchema::LISTS))],
            'title' => 'nullable|string|max:190',
            'text' => 'nullable|string|max:2000',
            'image' => 'nullable|string|max:2000',
            'link' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ];
    }

   
public function storeItem(Request $r)
{
    $data = $r->validate($this->itemRules());

    $data['is_active'] = $r->boolean('is_active', true);

    $data['sort_order'] = $data['sort_order']
        ?? ((int) ContentItem::where('list', $data['list'])->max('sort_order') + 1);

    $item = ContentItem::create($data);

    return response()->json([
        'success' => true,
        'message' => 'Content item added successfully.',
        'item' => $item,
    ], 201);
}

public function syncBrandProducts(Request $r)
{
    $data = $r->validate([
        'section' => [
            'required',
            'string',
            Rule::in($this->sectionOptions('brand_sections')),
        ],
        'products' => 'present|array|max:8',
        'products.*' => [
            'required',
            'string',
            'distinct',
            'exists:products,slug',
        ],
    ]);

    \Illuminate\Support\Facades\DB::transaction(function () use ($data) {

        $section = $data['section'];
        $selectedProducts = $data['products'];

        $existingItems = ContentItem::where('list', 'brand_products')
            ->where('text', $section)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        // Remove products that are no longer selected.
        ContentItem::where('list', 'brand_products')
            ->where('text', $section)
            ->whereNotIn('link', $selectedProducts)
            ->delete();

        // Keep one record per product and remove any old duplicates.
        foreach ($existingItems->groupBy('link') as $slug => $records) {
            $records->slice(1)->each(function ($item) {
                $item->delete();
            });
        }

        $savedSlugs = ContentItem::where('list', 'brand_products')
            ->where('text', $section)
            ->pluck('link')
            ->all();

        $nextOrder = (int) ContentItem::where('list', 'brand_products')
            ->max('sort_order') + 1;

        foreach ($selectedProducts as $slug) {

            if (in_array($slug, $savedSlugs, true)) {
                continue;
            }

            ContentItem::create([
                'list' => 'brand_products',
                'text' => $section,
                'link' => $slug,
                'sort_order' => $nextOrder++,
                'is_active' => true,
            ]);
        }
    });

    return response()->json([
        'message' => 'Brand products saved successfully.',
    ]);
}

public function syncPopularProducts(Request $r)
{
    $data = $r->validate([
        'items' => 'present|array|max:100',
        'items.*.product' => [
            'required',
            'string',
            'distinct',
            'exists:products,slug',
        ],
        'items.*.title' => 'nullable|string|max:190',
        'items.*.image' => 'nullable|string|max:500',
    ]);

    \Illuminate\Support\Facades\DB::transaction(function () use ($data) {

        $selectedItems = $data['items'];

        $selectedSlugs = collect($selectedItems)
            ->pluck('product')
            ->all();

        // Remove unchecked products.
        $deleteQuery = ContentItem::where('list', 'popular');

        if (count($selectedSlugs) > 0) {
            $deleteQuery->whereNotIn('link', $selectedSlugs);
        }

        $deleteQuery->delete();

        // Load existing records.
        $existingItems = ContentItem::where('list', 'popular')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        // Remove duplicate records for the same product.
        $uniqueItems = [];

        foreach ($existingItems as $existing) {

            if (in_array($existing->link, $uniqueItems, true)) {
                $existing->delete();
                continue;
            }

            $uniqueItems[] = $existing->link;
        }

        // Reload clean records.
        $existingItems = ContentItem::where('list', 'popular')
            ->get()
            ->keyBy('link');

        foreach ($selectedItems as $index => $selected) {

            $slug = $selected['product'];

            $itemData = [
                'title' => $selected['title'] ?? '',
                'image' => $selected['image'] ?? '',
                'link' => $slug,
                'sort_order' => $index + 1,
                'is_active' => true,
            ];

            $existing = $existingItems->get($slug);

            if ($existing) {

                $existing->update($itemData);

            } else {

                ContentItem::create(array_merge(
                    $itemData,
                    ['list' => 'popular']
                ));
            }
        }
    });

    return response()->json([
        'message' => 'Popular products saved successfully.',
    ]);
}

    
public function updateItem(Request $r, ContentItem $contentItem)
{
    $rules = \Illuminate\Support\Arr::except(
        $this->itemRules(),
        'list'
    );

    $data = $r->validate($rules);

    // Checkbox পাঠানো হলে শুধু তখনই status update হবে।
    if ($r->has('is_active')) {
        $data['is_active'] = $r->boolean('is_active');
    }

    $data['sort_order'] = $data['sort_order']
        ?? $contentItem->sort_order;

    $contentItem->update($data);

    return response()->json([
        'success' => true,
        'message' => 'Content item updated successfully.',
        'item' => $contentItem->fresh(),
    ]);
}


    public function deleteItem(ContentItem $contentItem) {
        $contentItem->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
