<?php

namespace App\Http\Controllers;

use App\Http\Requests\MaterialRequest;
use App\Services\CategoryService;
use App\Services\MaterialService;

class MaterialController extends Controller
{
    protected MaterialService $materialService;
    protected CategoryService $categoryService;

    public function __construct(
        MaterialService $materialService,
        CategoryService $categoryService
    ) {
        $this->materialService = $materialService;
        $this->categoryService = $categoryService;
    }

    /**
     * Display materials.
     */
    public function index()
    {
        $materials = $this->materialService->getAll();

        return view('material.index', compact('materials'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $categories = $this->categoryService->getAll();

        return view('material.create', compact('categories'));
    }

    /**
     * Store material.
     */
    public function store(MaterialRequest $request)
    {
        $this->materialService->create($request->validated());

        return redirect()
            ->route('materials.index')
            ->with('success', 'Material created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit($id)
    {
        $material = $this->materialService->find($id);
        $categories = $this->categoryService->getAll();

        return view('material.edit', compact('material', 'categories'));
    }

    /**
     * Update material.
     */
    public function update(MaterialRequest $request, $id)
    {
        $this->materialService->update($id, $request->validated());

        return redirect()
            ->route('materials.index')
            ->with('success', 'Material updated successfully.');
    }

    /**
     * Soft delete material.
     */
    public function destroy($id)
    {
        $this->materialService->delete($id);

        return redirect()
            ->route('materials.index')
            ->with('success', 'Material deleted successfully.');
    }

    /**
     * Return materials based on selected category.
    */
    public function getByCategory($categoryId)
    {
        $materials = $this->materialService->getByCategory($categoryId);

        return response()->json($materials);
    }
}