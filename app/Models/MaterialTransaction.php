<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MaterialTransaction extends Model
{
    use HasFactory;
    protected $fillable = [

        'material_id',
        'transaction_date',
        'quantity',
        'type'
    ];

    /**
     * Transaction belongs to Material
     */
    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}