<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Material extends Model
{
    use SoftDeletes,HasFactory;

    protected $fillable = [

        'category_id',

        'material_name',

        'opening_balance'

    ];

    /**
     * Material belongs to Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Material has many Transactions
     */
    public function transactions()
    {
        return $this->hasMany(MaterialTransaction::class);
    }

    /**
     * Current Balance
     */
    public function getCurrentBalanceAttribute()
    {
        return $this->opening_balance +
           $this->transactions->sum('quantity');
    }
}