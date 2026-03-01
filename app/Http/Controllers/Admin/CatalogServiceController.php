<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatalogService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CatalogServiceController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/CatalogServices/Index', [
            'services' => CatalogService::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/CatalogServices/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'brand_slug' => ['nullable','string','max:50'],
            'name' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'price' => ['required','numeric','min:0'],
            'is_active' => ['required','boolean'],
        ]);

        CatalogService::create($data);

        return redirect()->route('admin.catalog-services.index');
    }

    public function edit(CatalogService $catalogService)
    {
        return Inertia::render('Admin/CatalogServices/Edit', [
            'service' => $catalogService,
        ]);
    }

    public function update(Request $request, CatalogService $catalogService)
    {
        $data = $request->validate([
            'brand_slug' => ['nullable','string','max:50'],
            'name' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'price' => ['required','numeric','min:0'],
            'is_active' => ['required','boolean'],
        ]);

        $catalogService->update($data);

        return redirect()->route('admin.catalog-services.index');
    }

    public function destroy(CatalogService $catalogService)
    {
        $catalogService->delete();

        return redirect()->route('admin.catalog-services.index');
    }
}
