<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ElasticsearchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    protected $elasticservice;

    public function __construct(ElasticsearchService $elasticservice)
    {
        $this->elasticservice = $elasticservice;
    }

    public function index()
    {
        return response()->json(Product::paginate(10));
    }

    public function search(Request $request)
    {
        $query = $request->query('query');
        if (!$query) return response()->json([]);

        // Cache por 60 segundos com chave baseada na busca
        $cacheKey = 'search_' . md5($query . serialize($request->all()));

        return Cache::remember($cacheKey, 60, function () use ($query) {
            $results = $this->elasticservice->search($query);
            return collect($results['hits']['hits'] ?? [])->map(function ($hit) {
                return array_merge(['id' => $hit['_id']], $hit['_source']);
            });
        });
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3',
            'description' => 'required|string',
            'sku' => 'required|string|unique:products',
            'category' => 'required|string',
            'price' => 'required|numeric|min:0.01',
        ]);

        $product = Product::create($data);
        $this->elasticservice->indexProduct($product);

        return response()->json($product, 201);
    }

    public function show(Product $product)
    {
        // Cache individual por 120 segundos
        return Cache::remember("product_{$product->id}", 120, function () use ($product) {
            return $product;
        });
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'string|min:3',
            'description' => 'string',
            'category' => 'string',
            'price' => 'numeric|min:0.01',
        ]);

        $product->update($data);
        $this->elasticservice->indexProduct($product);

        // Invalida o cache
        Cache::forget("product_{$product->id}");
        
        return response()->json($product);
    }

    public function destroy(Product $product)
    {
        $this->elasticservice->deleteProduct($product);
        
        // Invalida o cache
        Cache::forget("product_{$product->id}");
        
        $product->delete();

        return response()->json(null, 204);
    }
}
