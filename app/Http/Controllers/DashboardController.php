<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use App\Models\User;
use App\Models\CatalogBrand;
use App\Models\CatalogProduct;
use App\Models\CatalogService;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $stats = null;
        $charts = null;

        // Solo el propietario ve estadísticas completas
        if ($user && $user->is_propietario) {
            try {
                $stats = [
                    'totalUsuarios'  => User::where('is_clientes', true)->count(),
                    'totalMarcas'    => CatalogBrand::count(),
                    'totalProductos' => CatalogProduct::count(),
                    'totalServicios' => CatalogService::count(),
                ];

                // Gráficos (Top 7)
                $charts = [
                    'productosPorMarca' => DB::table('catalog_products')
                        ->select('brand_slug', DB::raw('count(*) as total'))
                        ->groupBy('brand_slug')
                        ->orderByDesc('total')
                        ->limit(7)
                        ->get(),

                    'serviciosPorMarca' => DB::table('catalog_services')
                        ->select('brand_slug', DB::raw('count(*) as total'))
                        ->groupBy('brand_slug')
                        ->orderByDesc('total')
                        ->limit(7)
                        ->get(),
                ];
            } catch (\Throwable $e) {
                Log::error('Error al cargar estadísticas del dashboard', [
                    'exception' => $e->getMessage(),
                ]);

                $stats = [
                    'totalUsuarios'  => 0,
                    'totalMarcas'    => 0,
                    'totalProductos' => 0,
                    'totalServicios' => 0,
                ];
                $charts = null;
            }
        }

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'charts' => $charts,
        ]);
    }

    /**
     * Exportar reporte en PDF (placeholder)
     */
    public function exportPDF(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->is_propietario) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        return response()->json(['message' => 'Funcionalidad de exportación PDF en desarrollo']);
    }

    /**
     * Exportar reporte en Excel (placeholder)
     */
    public function exportExcel(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->is_propietario) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        return response()->json(['message' => 'Funcionalidad de exportación Excel en desarrollo']);
    }
}