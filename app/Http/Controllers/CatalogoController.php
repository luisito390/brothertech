<?php

namespace App\Http\Controllers;

use App\Models\CatalogBrand;
use App\Models\CatalogProduct;
use Inertia\Inertia;

class CatalogoController extends Controller
{
    /**
     * Catálogo público: lista marcas desde DB
     */
    public function index()
    {
        $brands = CatalogBrand::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'logo_path', 'is_active']);

        return Inertia::render('Catalogo/Index', [
            'brands' => $brands,
        ]);
    }

    /**
     * Catálogo público: productos por marca
     */
    public function brand(string $brand)
    {
        // Validamos que la marca exista y esté activa
        $brandRow = CatalogBrand::query()
            ->where('slug', $brand)
            ->where('is_active', true)
            ->firstOrFail(['id', 'name', 'slug', 'logo_path', 'is_active']);

        $products = CatalogProduct::query()
            ->where('brand_slug', $brandRow->slug)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id','name','description','price','stock','image_path','brand_slug']);

        return Inertia::render('Catalogo/Brand', [
            'brand' => $brandRow->slug,
            'brandInfo' => $brandRow,
            'products' => $products,
        ]);
    }
}
