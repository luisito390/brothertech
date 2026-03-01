<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductView extends Model
{
    use HasFactory;

    protected $fillable = [
        'catalog_product_id',
        'user_id',
        'ip',
        'user_agent',
    ];

    /**
     * Relación: una visita pertenece a un producto del catálogo
     */
    public function product()
    {
        return $this->belongsTo(CatalogProduct::class, 'catalog_product_id');
    }
}