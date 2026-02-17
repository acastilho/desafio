<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        return Product::paginate(10);
    }

    public function store(StoreProductRequest $request)
    {
        $product = Product::create($request->validated());
        return response()->json($product, 201);
    }

    public function show($id)
    {
        return Product::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $validated = $request->validate([
            'sku' => 'sometimes|string|unique:products,sku,' . $id,
            'name' => 'sometimes|string|min:3',
            'price' => 'sometimes|numeric|gt:0'
        ]);

        $product->update($validated);
        Cache::flush();
        return response()->json($product, 200);
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        Cache::flush();
        return response()->noContent();
    }

    /**
     * Método para Upload de Imagem
     */
    public function uploadImage(Request $request, $id)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $product = Product::findOrFail($id);

        if ($request->hasFile('image')) {
            // Deleta a imagem anterior se existir
            if ($product->image_url) {
                $oldPath = str_replace('/storage/', '', $product->image_url);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('image')->store('products', 'public');
            $product->update(['image_url' => Storage::url($path)]);
            
            Cache::flush();

            return response()->json([
                'message' => 'Imagem enviada com sucesso!',
                'url' => asset($product->image_url)
            ], 200);
        }

        return response()->json(['error' => 'Falha no upload'], 400);
    }
}
