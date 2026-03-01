<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatalogProduct;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class InventoryMovementController extends Controller
{
    public function index(Request $request)
    {
        $products = CatalogProduct::query()
            ->orderBy('name')
            ->get(['id', 'name', 'brand_slug', 'stock']);

        $movements = InventoryMovement::query()
            ->with(['product:id,name,brand_slug', 'user:id,nombre,email'])
            ->latest('occurred_at')
            ->limit(50)
            ->get()
            ->map(function ($m) {
                return [
                    'id' => $m->id,
                    'occurred_at' => $m->occurred_at?->toDateTimeString(),
                    'type' => $m->type,
                    'qty' => (int) $m->qty,
                    'note' => $m->note,
                    'product' => $m->product ? [
                        'id' => $m->product->id,
                        'name' => $m->product->name,
                        'brand_slug' => $m->product->brand_slug,
                    ] : null,
                    'user' => $m->user ? [
                        'nombre' => $m->user->nombre,
                        'email' => $m->user->email,
                    ] : null,
                ];
            });

        return Inertia::render('Admin/InventoryMovements/Index', [
            'products' => $products,
            'movements' => $movements,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'catalog_product_id' => ['required', 'exists:catalog_products,id'],
            'type' => ['required', 'in:in,out,adjust'],
            'qty' => ['required', 'integer', 'min:1'],
            'occurred_at' => ['nullable', 'date'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($data, $request) {
            $product = CatalogProduct::lockForUpdate()->findOrFail($data['catalog_product_id']);

            // Calcular nuevo stock
            $current = (int) $product->stock;
            $qty = (int) $data['qty'];

            if ($data['type'] === 'in') {
                $newStock = $current + $qty;
            } elseif ($data['type'] === 'out') {
                $newStock = $current - $qty;
                if ($newStock < 0) {
                    abort(422, 'La salida no puede dejar stock negativo.');
                }
            } else {
                // adjust: ajuste manual (interpreta qty como NUEVO stock)
                // ejemplo: qty=50 => stock pasa a 50
                $newStock = $qty;
            }

            // Registrar movimiento
            InventoryMovement::create([
                'catalog_product_id' => $product->id,
                'type' => $data['type'],
                'qty' => $qty,
                'occurred_at' => $data['occurred_at'] ?? now(),
                'user_id' => $request->user()?->id,
                'note' => $data['note'] ?? null,
            ]);

            // Actualizar stock actual
            $product->update(['stock' => $newStock]);
        });

        return redirect()
            ->route('admin.inventory-movements.index')
            ->with('success', 'Movimiento registrado y stock actualizado.');
    }
}