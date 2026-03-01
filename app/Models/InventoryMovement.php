<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryMovement extends Model
{
    protected $fillable = [
        'catalog_product_id',
        'type',
        'qty',
        'occurred_at',
        'user_id',
        'note',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(CatalogProduct::class, 'catalog_product_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}