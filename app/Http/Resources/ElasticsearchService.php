<?php
namespace App\Services;

use Elastic\Elasticsearch\ClientBuilder;
use App\Models\Product;

class ElasticsearchService
{
    protected $client;

    public function __construct()
    {
        $this->client = ClientBuilder::create()
            ->setHosts([config('database.connections.elasticsearch.hosts')])
            ->build();
    }

    public function indexProduct(Product $product)
    {
        return $this->client->index([
            'index' => 'products',
            'id'    => $product->id,
            'body'  => $product->toArray()
        ]);
    }

    public function deleteProduct($productId)
    {
        return $this->client->delete([
            'index' => 'products',
            'id'    => $productId
        ]);
    }
}