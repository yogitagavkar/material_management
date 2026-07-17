<?php

namespace App\Http\Controllers;

use App\Services\MaterialService;

class ManageMaterialController extends Controller
{
    protected MaterialService $materialService;

    public function __construct(MaterialService $materialService)
    {
        $this->materialService = $materialService;
    }

    /**
     * Display all materials with current balance.
     */
    public function index()
    {
        $materials = $this->materialService->getAll();

        return view('manage.index', compact('materials'));
    }
}