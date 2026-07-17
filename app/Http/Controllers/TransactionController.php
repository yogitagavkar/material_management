<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Services\CategoryService;
use App\Services\MaterialService;
use App\Services\TransactionService;

class TransactionController extends Controller
{
    protected TransactionService $transactionService;
    protected CategoryService $categoryService;
    protected MaterialService $materialService;

    public function __construct(
        TransactionService $transactionService,
        CategoryService $categoryService,
        MaterialService $materialService
    ) {
        $this->transactionService = $transactionService;
        $this->categoryService = $categoryService;
        $this->materialService = $materialService;
    }

    /**
     * Show transaction form.
     */
    public function create()
    {
        $categories = $this->categoryService->getAll();

        return view(
            'transaction.create',
            compact('categories')
        );
    }

    public function store(TransactionRequest $request)
    {
        $this->transactionService->store($request->validated());

        return redirect()
            ->route('transactions.create')
            ->with('success', 'Transaction saved successfully.');
    }
}