<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Product;
use App\Services\ElasticsearchService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\Test;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->mock(ElasticsearchService::class, function (MockInterface $mock) {
            $mock->shouldIgnoreMissing(); 
            $mock->shouldReceive('search')->andReturn([
                'hits' => [
                    'total' => ['value' => 1],
                    'hits' => [['_source' => ['name' => 'Produto Mockado', 'price' => 100.00]]]
                ]
            ]);
        });
    }

    #[Test]
    public function it_can_create_a_product_and_persist_in_database()
    {
        $payload = [
            'name' => 'Monitor Teste',
            'sku' => 'MON-TEST',
            'price' => 500.00,
            'category' => 'Teste'
        ];

        $response = $this->postJson('/api/products', $payload);

        $response->assertStatus(201);
        $this->assertDatabaseHas('products', ['sku' => 'MON-TEST']);
    }

    #[Test]
    public function it_can_update_a_product()
    {
        $product = Product::create([
            'name' => 'Nome Antigo',
            'sku' => 'UPDATE-1',
            'price' => 100,
            'category' => 'Test'
        ]);

        $payload = [
            'name' => 'Nome Atualizado',
            'price' => 150.00
        ];

        $response = $this->putJson("/api/products/{$product->id}", $payload);

        $response->assertStatus(200);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Nome Atualizado',
            'price' => 150.00
        ]);
    }

    #[Test]
    public function it_can_search_products_via_api()
    {
        $response = $this->getJson('/api/products/search?query=Teste');
        $response->assertStatus(200);
    }

    #[Test]
    public function it_can_delete_a_product()
    {
        $product = Product::create([
            'name' => 'Delete Me',
            'sku' => 'DEL-1',
            'price' => 10,
            'category' => 'Test'
        ]);

        $response = $this->deleteJson("/api/products/{$product->id}");
        $response->assertStatus(200);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
