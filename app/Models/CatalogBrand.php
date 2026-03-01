<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogBrand extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'logo_path',
        'description',
        'is_active',
        'cover_path',
    ];
}
