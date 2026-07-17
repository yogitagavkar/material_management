<?php

namespace App\Services;

use App\Models\Material;
use App\Models\MaterialTransaction;
use Illuminate\Validation\ValidationException;

class TransactionService
{
    public function store(array $data)
    {
        $material = Material::findOrFail($data['material_id']);

        $currentBalance = $material->current_balance;

        if (
            $data['transaction_type'] === 'OUTWARD' &&
            $data['quantity'] > $currentBalance
        ) {
            throw ValidationException::withMessages([
                'quantity' => 'Insufficient stock available.',
            ]);
        }

        $quantity = $data['transaction_type'] === 'OUTWARD'
            ? -abs($data['quantity'])
            : abs($data['quantity']);

        MaterialTransaction::create([
            'material_id'      => $data['material_id'],
            'transaction_date' => $data['transaction_date'],
            'type'             => $data['transaction_type'],
            'quantity'         => $quantity,
        ]);
    }
}