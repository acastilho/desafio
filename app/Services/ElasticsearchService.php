<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Elastic\Elasticsearch\ClientBuilder;
use App\Models\Product;
use Exception;

class ElasticsearchService
{
    protected $client;

    public function __construct()
    {
        try {
            // Usando o builder de forma mais direta
            $this->client = ClientBuilder::create()
                ->setHosts(['http://elasticsearch:9200'])
                ->build();
        } catch (Exception $e) {
            \Log::error("Erro ao instanciar Elasticsearch: " . $e->getMessage());
        }
    }

    public function search(array $params)
    {
        try {
            if (!$this->client) return ['hits' => ['total' => 0, 'hits' => []]];

            $must = [];
            if (!empty($params['q'])) {
                $must[] = [
                    'multi_match' => [
                        'query' => $params['q'],
                        'fields' => ['name', 'description'],
                        'fuzziness' => 'AUTO'
                    ]
                ];
            }

            $query = [
                'index' => 'products',
                'body'  => [
                    'query' => [
                        'bool' => [
                            'must' => $must ?: ['match_all' => new \stdClass()],
                            'filter' => !empty($params['category']) ? [['term' => ['category.keyword' => $params['category']]]] : []
                        ]
                    ]
                ]
            ];

            return $this->client->search($query)->asArray();
        } catch (Exception $e) {
            \Log::error("Erro na busca Elasticsearch: " . $e->getMessage());
            return ['error' => 'Search temporarily unavailable', 'hits' => ['total' => 0, 'hits' => []]];
        }
    }

    public function indexProduct(Product $product)
    {
        try {
            return $this->client->index([
                'index' => 'products',
                'id'    => $product->id,
                'body'  => $product->toArray()
            ]);
        } catch (Exception $e) {
            \Log::error("Erro ao indexar: " . $e->getMessage());
        }
    }

    public function deleteProduct($id)
    {
        try {
            return $this->client->delete(['index' => 'products', 'id' => $id]);
        } catch (Exception $e) {
            \Log::error("Erro ao deletar do índice: " . $e->getMessage());
        }
    }
}
