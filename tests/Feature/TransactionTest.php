<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Category;
use App\Models\Material;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_transaction_can_be_created(): void
    {
        $category = Category::factory()->create();

        $material = Material::factory()->create([
            'category_id' => $category->id,
        ]);

        $response = $this->post(route('transactions.store'), [
            'material_id' => $material->id,
            'transaction_date' => now()->toDateString(),
            'quantity' => 25,
            'type' => 'INWARD',
        ]);

        $response->assertRedirect(route('transactions.create'));

        $this->assertDatabaseHas('material_transactions', [
            'material_id' => $material->id,
            'quantity' => 25,
        ]);
    }
}