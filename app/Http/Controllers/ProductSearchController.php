<?php

namespace App\Http\Controllers;

use App\Services\ElasticsearchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductSearchController extends Controller
{
    protected $elasticsearch;

    public function __construct(ElasticsearchService $elasticsearch)
    {
        $this->elasticsearch = $elasticsearch;
    }

    public function search(Request $request)
    {
        // Criar uma chave única de cache baseada em todos os parâmetros da query
        $cacheKey = 'search_' . md5(json_encode($request->all()));

        return Cache::remember($cacheKey, 60, function () use ($request) {
            $params = [
                'q' => $request->get('q'),
                'category' => $request->get('category'),
                'min_price' => $request->get('min_price'),
                'max_price' => $request->get('max_price'),
                'status' => $request->get('status', 'active'),
                'sort' => $request->get('sort', 'created_at'),
                'order' => $request->get('order', 'desc'),
                'page' => $request->get('page', 1),
                'per_page' => 10
            ];

            return $this->elasticsearch->search($params);
        });
    }
}
