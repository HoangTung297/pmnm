<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'product_name',
        'category',
        'brand',
        'price',
        'sizes',
        'color',
        'stock',
        'image_path',
    ];

    protected $casts = [
        'price' => 'integer',
        'stock' => 'integer',
    ];

    public function getImageUrlAttribute(): string
    {
        if ($this->image_path) {
            if (Str::startsWith($this->image_path, ['http://', 'https://', '/'])) {
                return $this->image_path;
            }

            return asset('storage/' . ltrim($this->image_path, '/'));
        }

        $category = $this->category ?? '';
        $images = match (true) {
            str_contains($category, 'Giày') => [
                'photo-1542291026-7eec264c27ff',
                'photo-1552346154-21d32810aba3',
                'photo-1608231387042-66d1773070a5',
            ],
            str_contains($category, 'Quả Bóng') => [
                'photo-1519861531473-9200262188bf',
                'photo-1546519638-68e109498ffc',
            ],
            str_contains($category, 'Áo'),
            str_contains($category, 'Quần') => [
                'photo-1521572163474-6864f9cf17ab',
                'photo-1551488831-00ddcb6c6bd3',
                'photo-1562157873-818bc0726f68',
            ],
            default => [
                'photo-1518407613690-d9fc990e795f',
                'photo-1519861531473-9200262188bf',
            ],
        };

        $image = $images[$this->id % count($images)];

        return "https://images.unsplash.com/{$image}?auto=format&fit=crop&w=700&q=85";
    }
}
