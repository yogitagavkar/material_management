<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MaterialTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_material_can_be_created(): void
    {
        $category = Category::factory()->create();

        $response = $this->post(route('materials.store'), [
            'category_id' => $category->id,
            'material_name' => 'Steel Rod',
            'opening_balance' => 100.50,
        ]);

        $response->assertRedirect(route('materials.index'));

        $this->assertDatabaseHas('materials', [
            'material_name' => 'Steel Rod',
        ]);
    }
}