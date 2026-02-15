<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\Product;

class ElasticsearchService
{
    protected string $baseUrl = 'http://elasticsearch:9200';

    public function search($term)
    {
        return Http::post("{$this->baseUrl}/products/_search", [
            'query' => [
                'multi_match' => [
                    'query' => $term,
                    'fields' => ['name', 'description', 'category'],
                    'fuzziness' => 'AUTO'
                ]
            ]
        ])->json();
    }

    public function indexProduct(Product $product)
    {
        // Adicionamos ?refresh=wait_for para sincronia total na API
        return Http::put("{$this->baseUrl}/products/_doc/{$product->id}?refresh=wait_for", [
            'name'        => $product->name,
            'description' => $product->description,
            'sku'         => $product->sku,
            'category'    => $product->category,
            'price'       => (float) $product->price,
        ]);
    }

    public function deleteProduct(Product $product)
    {
        return Http::delete("{$this->baseUrl}/products/_doc/{$product->id}?refresh=wait_for");
    }
}
