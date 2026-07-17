<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Services\CategoryService;

class CategoryController extends Controller
{
    protected CategoryService $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    /**
     * Display category listing.
     */
    public function index()
    {
        $categories = $this->categoryService->getAll();

        return view('category.index', compact('categories'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('category.create');
    }

    /**
     * Store category.
     */
    public function store(CategoryRequest $request)
    {
        $this->categoryService->create($request->validated());

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit($id)
    {
        $category = $this->categoryService->find($id);

        return view('category.edit', compact('category'));
    }

    /**
     * Update category.
     */
    public function update(CategoryRequest $request, $id)
    {
        $this->categoryService->update($id, $request->validated());

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Soft delete category.
     */
    public function destroy($id)
    {
        $this->categoryService->delete($id);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}