<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatalogBrand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class CatalogBrandController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/CatalogBrands/Index', [
            'brands' => CatalogBrand::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/CatalogBrands/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
        ]);

        $slug = Str::slug($data['name']);

        if (CatalogBrand::where('slug', $slug)->exists()) {
            return back()->withErrors(['name' => 'Ya existe una marca con ese nombre/slug.'])->withInput();
        }

        $logoPath = null;
        $coverPath = null;

        if ($request->hasFile('logo')) {
            $logoPath = $this->storeBrandLogo($request->file('logo'), $slug);
        }

        if ($request->hasFile('cover')) {
            $coverPath = $this->storeBrandCover($request->file('cover'), $slug);
        }

        CatalogBrand::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'is_active' => $data['is_active'],
            'logo_path' => $logoPath,
            'cover_path' => $coverPath,
        ]);

        return redirect()->route('admin.catalog-brands.index');
    }

    public function edit(CatalogBrand $catalogBrand)
    {
        return Inertia::render('Admin/CatalogBrands/Edit', [
            'brand' => $catalogBrand,
        ]);
    }

    public function update(Request $request, CatalogBrand $catalogBrand)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
        ]);

        $newSlug = Str::slug($data['name']);

        $exists = CatalogBrand::where('slug', $newSlug)
            ->where('id', '!=', $catalogBrand->id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['name' => 'Ya existe otra marca con ese nombre/slug.'])->withInput();
        }

        // LOGO
        if ($request->hasFile('logo')) {
            $oldLogo = $catalogBrand->logo_path;
            $catalogBrand->logo_path = $this->storeBrandLogo($request->file('logo'), $newSlug);
            $this->deletePublicBrandLogo($oldLogo);
        }

        // COVER
        if ($request->hasFile('cover')) {
            $oldCover = $catalogBrand->cover_path;
            $catalogBrand->cover_path = $this->storeBrandCover($request->file('cover'), $newSlug);
            $this->deletePublicBrandCover($oldCover);
        }

        $catalogBrand->name = $data['name'];
        $catalogBrand->slug = $newSlug;
        $catalogBrand->description = $data['description'] ?? null;
        $catalogBrand->is_active = $data['is_active'];
        $catalogBrand->save();

        return redirect()->route('admin.catalog-brands.index');
    }

    public function destroy(CatalogBrand $catalogBrand)
    {
        $this->deletePublicBrandLogo($catalogBrand->logo_path);
        $this->deletePublicBrandCover($catalogBrand->cover_path);

        $catalogBrand->delete();

        return redirect()->route('admin.catalog-brands.index');
    }

    private function storeBrandLogo($file, string $slug): string
    {
        $dir = public_path("img/brands");
        if (!is_dir($dir)) mkdir($dir, 0775, true);

        $filename = $slug . '_logo_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return "/img/brands/{$filename}";
    }

    private function storeBrandCover($file, string $slug): string
    {
        $dir = public_path("img/brands/covers");
        if (!is_dir($dir)) mkdir($dir, 0775, true);

        $filename = $slug . '_cover_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return "/img/brands/covers/{$filename}";
    }

    private function deletePublicBrandLogo(?string $logoPath): void
    {
        if (!$logoPath) return;
        if (!str_starts_with($logoPath, '/img/brands/')) return;

        $fullPath = public_path(ltrim($logoPath, '/'));
        if (is_file($fullPath)) @unlink($fullPath);
    }

    private function deletePublicBrandCover(?string $coverPath): void
    {
        if (!$coverPath) return;
        if (!str_starts_with($coverPath, '/img/brands/covers/')) return;

        $fullPath = public_path(ltrim($coverPath, '/'));
        if (is_file($fullPath)) @unlink($fullPath);
    }
}
