<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Elastic\Elasticsearch\ClientBuilder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    protected $elasticsearch;

    public function __construct()
    {
        // Configuração simples para o container do Docker
        $this->elasticsearch = ClientBuilder::create()
            ->setHosts(['http://elasticsearch:9200'])
            ->build();
    }

    public function findProductById(string $id)
    {
        $cacheKey = "product_show_{$id}";

        return Cache::remember($cacheKey, now()->addMinutes(2), function () use ($id) {
            return Product::findOrFail($id);
        });
    }

    /**
     * Busca Avançada no ElasticSearch
     */
    public function search(array $filters)
    {
        $params = [
            'index' => 'products',
            'body'  => [
                'query' => [
                    'bool' => [
                        'must' => [
                            ['match' => ['name' => $filters['query'] ?? '']]
                        ]
                    ]
                ]
            ]
        ];

        // Se houver categoria, adicionamos um filtro exato
        if (isset($filters['category'])) {
            $params['body']['query']['bool']['filter'][] = [
                'term' => ['category.keyword' => $filters['category']]
            ];
        }

        return $this->elasticsearch->search($params);
    }


    public function uploadProductImage(Product $product, UploadedFile $image): string
{
    // 1. Salva o arquivo no disco 's3' (MinIO)
    $path = $image->store("products", 's3');
    
    // 2. Para evitar o erro "Undefined method 'url'", 
    // usamos o método disk() explicitamente antes do url()
    $url = Storage::disk('s3')->url($path);
    
    // 3. Atualiza o banco de dados
    $product->update(['image_url' => $url]);

    return $url;
}

    public function invalidateCache(string $id)
    {
        Cache::forget("product_show_{$id}");
    }
}