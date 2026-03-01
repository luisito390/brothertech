<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Models\CatalogProduct;
use App\Models\CatalogBrand;
use App\Models\CatalogService;

use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\GlobalSearchController;
use App\Http\Controllers\CatalogoPublicController;

use App\Http\Controllers\Admin\CatalogProductController;
use App\Http\Controllers\Admin\CatalogServiceController;
use App\Http\Controllers\Admin\CatalogBrandController;
use App\Http\Controllers\Admin\InventoryMovementController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
})->name('welcome');

/**
 * Catálogo público (sin login)
 */
Route::get('/catalogo', function () {

    // Solo marcas activas
    $brands = CatalogBrand::where('is_active', true)
        ->orderBy('name')
        ->get(['id', 'name', 'slug', 'logo_path', 'cover_path', 'is_active']);

    // Servicios activos
    $services = CatalogService::where('is_active', true)
        ->orderBy('name')
        ->get(['id', 'brand_slug', 'name', 'description', 'price']);

    return Inertia::render('Catalogo/Index', [
        'brands' => $brands,
        'services' => $services,
    ]);
})->name('catalogo.index');

// Productos por marca (público)
Route::get('/catalogo/productos/{brand}', function ($brand) {
    $products = CatalogProduct::where('brand_slug', $brand)
        ->where('is_active', true)
        ->orderBy('name')
        ->get(['id', 'name', 'description', 'price', 'stock', 'image_path', 'brand_slug']);

    return Inertia::render('Catalogo/Brand', [
        'brand' => $brand,
        'products' => $products,
    ]);
})
    ->where('brand', '[A-Za-z0-9\-_]+')
    ->name('catalogo.brand');

/**
 * Detalle de producto público (abre en nueva pestaña)
 * URL ejemplo: /catalogo/producto/1
 */
Route::get('/catalogo/producto/{catalogProduct}', [CatalogoPublicController::class, 'showProduct'])
    ->name('catalogo.producto');

Route::get('/catalogo/search', [CatalogoPublicController::class, 'search'])
    ->name('catalogo.search');

/*
|--------------------------------------------------------------------------
| AUTH / VERIFIED
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Reportes
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/data', [ReporteController::class, 'data'])->name('reportes.data');

    // Usuarios (CRUD)
    Route::resource('usuarios', UsuarioController::class);

    // Buscador Global
    Route::get('/global-search', [GlobalSearchController::class, 'search'])->name('global.search');
});


/*
|--------------------------------------------------------------------------
| ADMIN CATALOGO (SOLO PROPIETARIO)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'propietario'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // INVENTARIO - MOVIMIENTOS (KARDEX)
        Route::get('/inventory-movements', [InventoryMovementController::class, 'index'])
            ->name('inventory-movements.index');

        Route::post('/inventory-movements', [InventoryMovementController::class, 'store'])
            ->name('inventory-movements.store');

        // MARCAS (CRUD)
        Route::get('/catalog-brands', [CatalogBrandController::class, 'index'])->name('catalog-brands.index');
        Route::get('/catalog-brands/create', [CatalogBrandController::class, 'create'])->name('catalog-brands.create');
        Route::post('/catalog-brands', [CatalogBrandController::class, 'store'])->name('catalog-brands.store');
        Route::get('/catalog-brands/{catalogBrand}/edit', [CatalogBrandController::class, 'edit'])->name('catalog-brands.edit');
        Route::put('/catalog-brands/{catalogBrand}', [CatalogBrandController::class, 'update'])->name('catalog-brands.update');
        Route::delete('/catalog-brands/{catalogBrand}', [CatalogBrandController::class, 'destroy'])->name('catalog-brands.destroy');

        // PRODUCTOS (CRUD)
        Route::get('/catalog-products', [CatalogProductController::class, 'index'])->name('catalog-products.index');
        Route::get('/catalog-products/create', [CatalogProductController::class, 'create'])->name('catalog-products.create');
        Route::post('/catalog-products', [CatalogProductController::class, 'store'])->name('catalog-products.store');
        Route::get('/catalog-products/{catalogProduct}/edit', [CatalogProductController::class, 'edit'])->name('catalog-products.edit');
        Route::put('/catalog-products/{catalogProduct}', [CatalogProductController::class, 'update'])->name('catalog-products.update');
        Route::delete('/catalog-products/{catalogProduct}', [CatalogProductController::class, 'destroy'])->name('catalog-products.destroy');

        // SERVICIOS (CRUD)
        Route::get('/catalog-services', [CatalogServiceController::class, 'index'])->name('catalog-services.index');
        Route::get('/catalog-services/create', [CatalogServiceController::class, 'create'])->name('catalog-services.create');
        Route::post('/catalog-services', [CatalogServiceController::class, 'store'])->name('catalog-services.store');
        Route::get('/catalog-services/{catalogService}/edit', [CatalogServiceController::class, 'edit'])->name('catalog-services.edit');
        Route::put('/catalog-services/{catalogService}', [CatalogServiceController::class, 'update'])->name('catalog-services.update');
        Route::delete('/catalog-services/{catalogService}', [CatalogServiceController::class, 'destroy'])->name('catalog-services.destroy');
    });

require __DIR__ . '/auth.php';