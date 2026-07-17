<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Category extends Model
{
    use SoftDeletes,HasFactory;

    protected $fillable = [
        'name'
    ];

    /**
     * Category has many Materials
     */
    public function materials()
    {
        return $this->hasMany(Material::class);
    }
}