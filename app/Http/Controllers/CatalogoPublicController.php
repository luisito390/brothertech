<?php

namespace App\Http\Controllers;

use App\Models\CatalogProduct;
use App\Models\ProductView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class CatalogoPublicController extends Controller
{
    /**
     * Detalle público de un producto (para abrir en nueva pestaña)
     * URL: /catalogo/producto/{catalogProduct}
     */
    public function showProduct(Request $request, CatalogProduct $catalogProduct)
    {
        // Solo permitir productos activos
        abort_unless((bool) $catalogProduct->is_active, 404);

        // ==============================
        // REGISTRAR VISITA DEL PRODUCTO
        // ==============================
        try {
            ProductView::create([
                'catalog_product_id' => $catalogProduct->id,
                'user_id' => Auth::check() ? Auth::id() : null,
                'ip' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 255),
            ]);
        } catch (\Throwable $e) {
            // No bloqueamos la vista del producto si falla el tracking
        }

        return Inertia::render('Catalogo/ProductShow', [
            'product' => [
                'id' => $catalogProduct->id,
                'brand_slug' => $catalogProduct->brand_slug,
                'name' => $catalogProduct->name,
                'description' => $catalogProduct->description,
                'price' => $catalogProduct->price,
                'stock' => $catalogProduct->stock,
                'image_path' => $catalogProduct->image_path,
            ],
        ]);
    }

    /**
     * Buscador público (JSON)
     * URL: /catalogo/search?q=...
     */
    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        // Evita búsquedas vacías o muy cortas
        if ($q === '' || mb_strlen($q) < 2) {
            return response()->json(['data' => []]);
        }

        $items = CatalogProduct::query()
            ->where('is_active', true)
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhere('brand_slug', 'like', "%{$q}%");
            })
            ->orderBy('name')
            ->limit(12)
            ->get(['id', 'brand_slug', 'name', 'price', 'stock', 'image_path']);

        return response()->json(['data' => $items]);
    }
}