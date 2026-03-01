<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\CatalogBrand;
use App\Models\CatalogProduct;
use App\Models\CatalogService;

class GlobalSearchController extends Controller
{
    public function search(Request $request)
    {
        $query = trim((string) $request->input('query', ''));

        if (mb_strlen($query) < 2) {
            return response()->json([]);
        }

        // Usuarios
        $usuarios = User::query()
            ->where('nombre', 'ilike', "%{$query}%")
            ->orWhere('email', 'ilike', "%{$query}%")
            ->limit(5)
            ->get()
            ->map(fn($u) => [
                'id' => $u->id,
                'title' => $u->nombre,
                'subtitle' => $u->email,
                'type' => 'Usuario',
                'url' => route('usuarios.index', ['search' => $u->nombre]),
                'category' => 'Usuarios',
            ]);

        // Marcas
        $brands = CatalogBrand::query()
            ->where('name', 'ilike', "%{$query}%")
            ->limit(5)
            ->get(['id','name','slug'])
            ->map(fn($b) => [
                'id' => $b->id,
                'title' => $b->name,
                'subtitle' => $b->slug,
                'type' => 'Marca',
                'url' => route('admin.catalog-brands.index', ['search' => $b->name]),
                'category' => 'Catálogo',
            ]);

        // Productos
        $products = CatalogProduct::query()
            ->where('name', 'ilike', "%{$query}%")
            ->limit(5)
            ->get(['id','name','brand_slug','price','stock'])
            ->map(fn($p) => [
                'id' => $p->id,
                'title' => $p->name,
                'subtitle' => $p->brand_slug . ' | ' . $p->price . ' | stock: ' . $p->stock,
                'type' => 'Producto',
                'url' => route('admin.catalog-products.index', ['search' => $p->name]),
                'category' => 'Catálogo',
            ]);

        // Servicios
        $services = CatalogService::query()
            ->where('name', 'ilike', "%{$query}%")
            ->limit(5)
            ->get(['id','name','brand_slug','price'])
            ->map(fn($s) => [
                'id' => $s->id,
                'title' => $s->name,
                'subtitle' => $s->brand_slug . ' | ' . $s->price,
                'type' => 'Servicio',
                'url' => route('admin.catalog-services.index', ['search' => $s->name]),
                'category' => 'Catálogo',
            ]);

        return response()->json([
            ...$usuarios,
            ...$brands,
            ...$products,
            ...$services,
        ]);
    }
}