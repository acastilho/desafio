<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    public function index()
    {
        return Product::paginate(10);
    }

    public function store(Request $request)
    {
        $product = Product::create($request->all());
        return response()->json($product, 201);
    }

    public function show($id)
    {
        return Product::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update($request->all());
        Cache::flush(); // Invalida o cache
        return response()->json($product, 200);
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        
        Cache::flush(); // Invalida o cache e Elasticsearch sync (via observer/events)

        return response()->noContent(); // Retorna Status 204
    }

    public function uploadImage(Request $request, $id)
    {
        // Lógica de upload para S3/MinIO
        return response()->json(['message' => 'Image uploaded'], 200);
    }
}
