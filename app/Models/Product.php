<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'variant_group_id',
        'variant_color',
        'variant_image',
        'gallery_images',
          'name',
        'slug',
        'category_id',
        'brand_id',
        'price',
        'discount_percentage',
        'stock',
        'image',
        'description',
        'sizes',
        'benefits',
        'use_to',
        'is_active',
              'is_popular',
          'is_new_arrival',
      ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_popular' => 'boolean',
        'is_new_arrival' => 'boolean',
        'gallery_images' => 'array',
    ];

    /** Hide colour/variant child products from public listings (they show on the main product's page). */
    public function scopeWithoutVariants($query)
    {
        return $query->whereNull('variant_group_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }
    public function variants()
    {
        return $this->hasMany(Product::class, 'variant_group_id')
            ->where('id', '!=', $this->id)
            ->where('is_active', true)
            ->orderBy('id');
    }

    public function variantGroup()
    {
        return $this->belongsTo(Product::class, 'variant_group_id');
    }
}


