<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ElasticsearchService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $elasticservice;

    public function __construct(ElasticsearchService $elasticservice)
    {
        $this->elasticservice = $elasticservice;
    }

    // LISTAR TODOS (MySQL)
    public function index()
    {
        return response()->json(Product::all());
    }

    // BUSCA (Elasticsearch)
    public function search(Request $request)
    {
        $query = $request->query('query');
        if (!$query) return response()->json([]);
        
        $results = $this->elasticservice->search($query);
        $products = collect($results['hits']['hits'] ?? [])->map(function ($hit) {
            return array_merge(['id' => $hit['_id']], $hit['_source']);
        });

        return response()->json($products);
    }

    // CRIAR
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'sku' => 'required|string|unique:products',
            'category' => 'required|string',
            'price' => 'required|numeric',
        ]);

        $product = Product::create($data);
        $this->elasticservice->indexProduct($product); // Sincroniza

        return response()->json($product, 201);
    }

    // VER UM
    public function show(Product $product)
    {
        return response()->json($product);
    }

    // ATUALIZAR
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'string',
            'description' => 'string',
            'category' => 'string',
            'price' => 'numeric',
        ]);

        $product->update($data);
        $this->elasticservice->indexProduct($product); // Atualiza no Elastic

        return response()->json($product);
    }

    // DELETAR
    public function destroy(Product $product)
    {
        $this->elasticservice->deleteProduct($product); // Remove do Elastic
        $product->delete(); // Remove do MySQL

        return response()->json(null, 204);
    }
}
