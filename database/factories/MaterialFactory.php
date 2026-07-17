<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Material;
use Illuminate\Database\Eloquent\Factories\Factory;

class MaterialFactory extends Factory
{
    protected $model = Material::class;

    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'material_name' => fake()->bothify('Material ##'),
            'opening_balance' => 100.50,
        ];
    }
}