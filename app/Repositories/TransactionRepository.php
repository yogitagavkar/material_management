<?php

namespace App\Repositories;

use App\Models\MaterialTransaction;

class TransactionRepository
{
    public function create(array $data)
    {
        return MaterialTransaction::create($data);
    }
}