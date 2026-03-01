<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogProduct extends Model
{
    protected $table = 'catalog_products';

    protected $fillable = [
        'brand_slug',
        'name',
        'description',
        'price',
        'stock',
        'image_path',
        'is_active',
    ];
}
