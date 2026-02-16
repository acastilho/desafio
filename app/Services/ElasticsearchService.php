<?php

namespace App\Services;

use Elastic\Elasticsearch\ClientBuilder;
use App\Models\Product;
use Exception;

class ElasticsearchService
{
    protected $client;

    public function __construct()
    {
        $this->client = ClientBuilder::create()
            ->setHosts(['http://elasticsearch:9200'])
            ->build();
    }

    public function indexProduct(Product $product)
    {
        try {
            return $this->client->index([
                'index' => 'products',
                'id'    => (string) $product->id,
                'body'  => [
                    'name'        => $product->name,
                    'description' => $product->description,
                    'sku'         => $product->sku,
                    'category'    => $product->category,
                    'price'       => (float) $product->price,
                    'image_url'   => $product->image_url,
                ],
            ]);
        } catch (Exception $e) {
            \Log::error("Erro ao indexar no Elastic: " . $e->getMessage());
        }
    }

    public function deleteProduct($id)
    {
        try {
            return $this->client->delete([
                'index' => 'products',
                'id'    => (string) $id
            ]);
        } catch (Exception $e) {
            // Se o índice não existir ou o ID não for encontrado, apenas ignoramos
            \Log::warning("Elasticsearch: Tentativa de delete falhou ou índice inexistente.");
        }
    }

    public function search($query)
    {
        try {
            $params = [
                'index' => 'products',
                'body'  => [
                    'query' => [
                        'multi_match' => [
                            'query'  => $query,
                            'fields' => ['name', 'description', 'sku', 'category'],
                            'fuzziness' => 'AUTO'
                        ],
                    ],
                ],
            ];
            return $this->client->search($params);
        } catch (Exception $e) {
            return null;
        }
    }
}
