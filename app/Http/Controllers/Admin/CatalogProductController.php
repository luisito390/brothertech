<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatalogProduct;
use App\Models\CatalogBrand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class CatalogProductController extends Controller
{
    public function index()
    {
        $brands = CatalogBrand::orderBy('name')->get(['id', 'name', 'slug', 'logo_path', 'is_active']);

        $products = CatalogProduct::orderBy('brand_slug')
            ->orderBy('name')
            ->get(['id','brand_slug','name','price','stock','is_active','image_path']);

        return Inertia::render('Admin/CatalogProducts/Index', [
            'brands' => $brands,
            'products' => $products,
        ]);
    }

    public function create(Request $request)
    {
        $brands = CatalogBrand::orderBy('name')->get(['id', 'name', 'slug', 'is_active']);

        // Si vienes desde "Nuevo producto" por marca:
        // /admin/catalog-products/create?brand=zkteco
        $initialBrand = $request->query('brand');

        return Inertia::render('Admin/CatalogProducts/Create', [
            'brands' => $brands,
            'initialBrand' => $initialBrand,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            // ahora exigimos que exista la marca en catalog_brands.slug
            'brand_slug' => ['required', 'string', 'max:50', 'exists:catalog_brands,slug'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $this->storePublicImage($request->file('image'), $data['brand_slug']);
        }

        CatalogProduct::create([
            'brand_slug' => Str::slug($data['brand_slug']),
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'stock' => $data['stock'],
            'is_active' => $data['is_active'],
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.catalog-products.index');
    }

    public function edit(CatalogProduct $catalogProduct)
    {
        $brands = CatalogBrand::orderBy('name')->get(['id', 'name', 'slug', 'is_active']);

        return Inertia::render('Admin/CatalogProducts/Edit', [
            'product' => $catalogProduct,
            'brands' => $brands,
        ]);
    }

    public function update(Request $request, CatalogProduct $catalogProduct)
    {
        $data = $request->validate([
            'brand_slug' => ['required', 'string', 'max:50', 'exists:catalog_brands,slug'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        if ($request->hasFile('image')) {
            $oldPath = $catalogProduct->image_path;

            $newPath = $this->storePublicImage($request->file('image'), $data['brand_slug']);
            $catalogProduct->image_path = $newPath;

            $this->deletePublicImage($oldPath);
        }

        $catalogProduct->brand_slug = Str::slug($data['brand_slug']);
        $catalogProduct->name = $data['name'];
        $catalogProduct->description = $data['description'] ?? null;
        $catalogProduct->price = $data['price'];
        $catalogProduct->stock = $data['stock'];
        $catalogProduct->is_active = $data['is_active'];
        $catalogProduct->save();

        return redirect()->route('admin.catalog-products.index');
    }

    public function destroy(CatalogProduct $catalogProduct)
    {
        $this->deletePublicImage($catalogProduct->image_path);
        $catalogProduct->delete();

        return redirect()->route('admin.catalog-products.index');
    }

    private function storePublicImage($file, string $brandSlug): string
    {
        $brand = Str::slug($brandSlug);
        $dir = public_path("img/products/{$brand}");

        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
            . '.' . $file->getClientOriginalExtension();

        $file->move($dir, $filename);

        return "/img/products/{$brand}/{$filename}";
    }

    private function deletePublicImage(?string $imagePath): void
    {
        if (!$imagePath) return;
        if (!str_starts_with($imagePath, '/img/products/')) return;

        $fullPath = public_path(ltrim($imagePath, '/'));
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
