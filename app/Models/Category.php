<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Category extends Model
{
    /** Max categories the admin can show in the storefront navbar. */
    public const NAVBAR_LIMIT = 4;

    protected $fillable = [
        'name',
        'navbar_name',
        'slug',
        'image',
        'parent_id',
        'sort_order',
        'is_active',
        'show_in_navbar',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'show_in_navbar' => 'boolean',
    ];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}