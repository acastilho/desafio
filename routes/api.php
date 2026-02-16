<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductSearchController;

// Rotas do CRUD (MySQL)
Route::apiResource('products', ProductController::class);

// Rota de Busca (Elasticsearch)
// Nota: O prefixo /api já é aplicado pelo Laravel, então aqui definimos apenas 'search/products'
Route::get('search/products', [ProductSearchController::class, 'search']);

// Rota de Upload (S3/MinIO)
Route::post('products/{id}/image', [ProductController::class, 'uploadImage']);

// Health Check
Route::get('health', function () {
    return response()->json(['status' => 'ok', 'services' => ['elasticsearch', 'redis', 'mysql']]);
});
