<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ElasticsearchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    protected $elasticsearch;

    public function __construct(ElasticsearchService $elasticsearch)
    {
        $this->elasticsearch = $elasticsearch;
    }

    /**
     * GET /api/products
     * Lista paginada diretamente do MySQL com filtros básicos.
     */
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        return response()->json($query->paginate(15));
    }

    /**
     * POST /api/products
     * Persistência MySQL + Indexação Elasticsearch.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3',
            'sku' => 'required|string|unique:products,sku',
            'price' => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'status' => 'string|in:active,inactive'
        ]);

        $product = Product::create($data);

        // Sincronização Síncrona com Elasticsearch
        $this->elasticsearch->indexProduct($product);
        
        // Invalida cache de buscas
        Cache::flush();

        return response()->json($product, 201);
    }

    /**
     * GET /api/products/{id}
     * Detalhes com Cache Redis (TTL 60-120s).
     */
    public function show($id)
    {
        return Cache::remember("product_{$id}", rand(60, 120), function () use ($id) {
            return Product::findOrFail($id);
        });
    }

    /**
     * PUT /api/products/{id}
     * Update MySQL + Update Elastic + Cache Flush.
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $data = $request->validate([
            'name' => 'string|min:3',
            'price' => 'numeric|min:0.01',
            'description' => 'nullable|string',
            'category' => 'string',
            'status' => 'string|in:active,inactive'
        ]);

        $product->update($data);

        // Atualiza índice e limpa cache
        $this->elasticsearch->indexProduct($product);
        Cache::forget("product_{$id}");
        Cache::flush();

        return response()->json($product);
    }

    /**
     * DELETE /api/products/{id}
     * Soft Delete MySQL + Remove Elastic + Cache Flush.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        // Remove do Elastic antes de deletar do Banco
        $this->elasticsearch->deleteProduct($product->id);
        
        $product->delete();
        
        Cache::forget("product_{$id}");
        Cache::flush();

        return response()->json(['message' => 'Produto removido com sucesso!']);
    }

    /**
     * POST /api/products/{id}/image
     * Integração Simulada AWS S3 (MinIO).
     */
    public function uploadImage(Request $request, $id)
    {
        $request->validate(['image' => 'required|image|max:2048']);
        $product = Product::findOrFail($id);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 's3');
            $url = Storage::disk('s3')->url($path);
            
            $product->update(['image_url' => $url]);
            $this->elasticsearch->indexProduct($product); // Atualiza no search também

            return response()->json(['url' => $url, 'message' => 'Upload S3 realizado!']);
        }
    }
}
