<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    protected $table = 'products';

    protected $primaryKey = 'product_id';

    protected $fillable = [
        'product_name',
        'description',
        'category_id',
        'brand_id',
        'league_id',
        'team_id',
        'unit',
        'import_price',
        'selling_price',
        'discount',
        'season',
        'player_name',
        'kit_type',
        'version',
        'target_group',
        'status',
    ];

    protected $casts = [
        'import_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'discount' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id', 'brand_id');
    }

    public function league(): BelongsTo
    {
        return $this->belongsTo(League::class, 'league_id', 'league_id');
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team_id', 'team_id');
    }

    public function productImages(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'product_id');
    }

    public function mainImage(): HasOne
    {
        return $this->hasOne(ProductImage::class, 'product_id', 'product_id')->where('is_main', true)->orderBy('image_id');
    }

    public function sizeMappings(): HasMany
    {
        return $this->hasMany(ProductSizeMapping::class, 'product_id', 'product_id');
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->relationLoaded('mainImage') && $this->mainImage) {
            return $this->mainImage->image_url;
        }

        if ($this->mainImage()->exists()) {
            return $this->mainImage->image_url;
        }

        $fallbacks = [
            'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1517466787929-bc90951d0974?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=800&q=80',
        ];

        return $fallbacks[$this->product_id % count($fallbacks)];
    }
}
