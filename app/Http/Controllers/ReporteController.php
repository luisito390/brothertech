<?php

namespace App\Http\Controllers;

use App\Models\CatalogBrand;
use App\Models\CatalogProduct;
use App\Models\CatalogService;
use App\Models\InventoryMovement;
use App\Models\ProductView;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Reportes/Index');
    }

    public function data(Request $request)
    {
        // =========================
        // FILTROS (from / to)
        // =========================
        $from = $request->input('from');
        $to = $request->input('to');

        $fromDate = $from ? Carbon::parse($from)->startOfDay() : now()->startOfMonth();
        $toDate = $to ? Carbon::parse($to)->endOfDay() : now()->endOfDay();

        // =========================
        // KPIs / MÉTRICAS RÁPIDAS
        // =========================
        $brandsCount = CatalogBrand::query()->count();
        $productsCount = CatalogProduct::query()->count();
        $servicesCount = CatalogService::query()->count();
        $totalStock = (int) CatalogProduct::query()->sum('stock');

        // =========================
        // MOVIMIENTOS POR MES
        // =========================
        $movementsByMonth = InventoryMovement::query()
            ->whereBetween('occurred_at', [$fromDate, $toDate])
            ->selectRaw("DATE_FORMAT(occurred_at, '%Y-%m') as month")
            ->selectRaw("SUM(CASE WHEN type = 'in' THEN qty ELSE 0 END) as qty_in")
            ->selectRaw("SUM(CASE WHEN type = 'out' THEN qty ELSE 0 END) as qty_out")
            ->selectRaw("SUM(CASE WHEN type = 'adjust' THEN qty ELSE 0 END) as qty_adjust")
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(function ($row) {
                $net = (int) $row->qty_in - (int) $row->qty_out;

                return [
                    'month' => $row->month,
                    'in' => (int) $row->qty_in,
                    'out' => (int) $row->qty_out,
                    'adjust' => (int) $row->qty_adjust,
                    'net' => $net,
                ];
            });

        // =========================
        // TOP PRODUCTOS POR STOCK
        // =========================
        $topStockProducts = CatalogProduct::query()
            ->orderByDesc('stock')
            ->limit(10)
            ->get(['id', 'name', 'brand_slug', 'price', 'stock']);

        // =========================
        // MOVIMIENTOS POR PRODUCTO
        // =========================
        $movementsByProduct = InventoryMovement::query()
            ->whereBetween('occurred_at', [$fromDate, $toDate])
            ->selectRaw("catalog_product_id")
            ->selectRaw("SUM(CASE WHEN type = 'in' THEN qty ELSE 0 END) as qty_in")
            ->selectRaw("SUM(CASE WHEN type = 'out' THEN qty ELSE 0 END) as qty_out")
            ->groupBy('catalog_product_id')
            ->with(['product:id,name,brand_slug,stock'])
            ->orderByRaw("(SUM(CASE WHEN type = 'in' THEN qty ELSE 0 END) - SUM(CASE WHEN type = 'out' THEN qty ELSE 0 END)) DESC")
            ->limit(20)
            ->get()
            ->map(function ($row) {
                return [
                    'product_id' => $row->catalog_product_id,
                    'product' => $row->product?->name,
                    'brand' => $row->product?->brand_slug,
                    'stock_current' => $row->product?->stock ?? 0,
                    'in' => (int) $row->qty_in,
                    'out' => (int) $row->qty_out,
                    'net' => (int) $row->qty_in - (int) $row->qty_out,
                ];
            });

        // =========================
        // TOP PRODUCTOS MÁS VISTOS
        // =========================
        $topViewedProducts = ProductView::query()
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->selectRaw('catalog_product_id, COUNT(*) as views')
            ->groupBy('catalog_product_id')
            ->orderByDesc('views')
            ->with(['product:id,name,brand_slug,price,stock'])
            ->limit(10)
            ->get()
            ->map(function ($row) {
                return [
                    'product_id' => (int) $row->catalog_product_id,
                    'name' => $row->product?->name,
                    'brand_slug' => $row->product?->brand_slug,
                    'price' => $row->product?->price,
                    'stock' => $row->product?->stock ?? 0,
                    'views' => (int) $row->views,
                ];
            });

        return response()->json([
            'filters' => [
                'from' => $fromDate->toDateString(),
                'to' => $toDate->toDateString(),
            ],
            'kpis' => [
                'brands' => $brandsCount,
                'products' => $productsCount,
                'services' => $servicesCount,
                'total_stock' => $totalStock,
            ],
            'charts' => [
                'movements_by_month' => $movementsByMonth,
            ],
            'tables' => [
                'top_stock_products' => $topStockProducts,
                'movements_by_product' => $movementsByProduct,
                'top_viewed_products' => $topViewedProducts,
            ],
        ]);
    }
}