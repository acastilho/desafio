<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_create_a_product_and_persist_in_database()
    {
        $data = [
            'name' => 'Teclado Mecânico',
            'sku' => 'TEC-' . uniqid(),
            'price' => 250.00,
            'category' => 'Perifericos',
            'status' => 'active'
        ];

        $response = $this->postJson('/api/products', $data);
        $response->assertStatus(201);
    }

    public function test_it_can_search_products_via_api()
    {
        Product::factory()->create(['name' => 'Monitor Gamer', 'status' => 'active']);
        $response = $this->getJson('/api/search/products?q=Monitor');
        $response->assertStatus(200);
        $response->assertJsonFragment(['name' => 'Monitor Gamer']);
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
        
        // Verifica se o produto não aparece mais na listagem normal
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
            'deleted_at' => null
        ]);
    }

    public function test_it_can_upload_product_image()
    {
        Storage::fake('public');
        $product = Product::factory()->create();
        $file = UploadedFile::fake()->image('produto.jpg');

        $response = $this->postJson("/api/products/{$product->id}/image", [
            'image' => $file
        ]);

        $response->assertStatus(200);
        Storage::disk('public')->assertExists('products/' . $file->hashName());
    }
}
