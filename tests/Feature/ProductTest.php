<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_create_a_product_and_persist_in_database()
    {
        $data = [
            'name' => 'Teclado Mecânico',
            'sku' => 'TEC-123',
            'price' => 250.00,
            'category' => 'Perifericos',
            'status' => 'active'
        ];

        $response = $this->postJson('/api/products', $data);
        $response->assertStatus(201);
        $this->assertDatabaseHas('products', ['sku' => 'TEC-123']);
    }

    public function test_it_can_search_products_via_api()
    {
        Product::factory()->create(['name' => 'Monitor Gamer']);

        // A URL deve ser /api/search/products conforme configurado na rota
        $response = $this->getJson('/api/search/products?q=Monitor');

        $response->assertStatus(200)
                 ->assertJsonFragment(['name' => 'Monitor Gamer']);
    }

    public function test_it_can_update_a_product()
    {
        $product = Product::factory()->create();
        $response = $this->putJson("/api/products/{$product->id}", ['price' => 500]);
        $response->assertStatus(200);
    }

    public function test_it_can_delete_a_product()
    {
        $product = Product::factory()->create();
        $response = $this->deleteJson("/api/products/{$product->id}");
        $response->assertStatus(204);
    }
}
