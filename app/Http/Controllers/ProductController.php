<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ElasticsearchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    protected $elasticsearch;

    public function __construct(ElasticsearchService $elasticsearch)
    {
        $this->elasticsearch = $elasticsearch;
    }

    public function store(Request $request)
    {
        $product = Product::create($request->all());
        $this->elasticsearch->indexProduct($product);
        Cache::flush();
        return response()->json($product, 201);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update($request->all());
        $this->elasticsearch->indexProduct($product);
        Cache::flush();
        return response()->json($product);
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $this->elasticsearch->deleteProduct($id);
        $product->delete();
        Cache::flush();
        return response()->json(['message' => 'Produto removido com sucesso!']);
    }
}
