<?php

namespace App\Http\Controllers;

use App\Services\ElasticsearchService;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ProductSearchController extends Controller
{
    protected $elasticsearch;

    public function __construct(ElasticsearchService $elasticsearch)
    {
        $this->elasticsearch = $elasticsearch;
    }

    public function search(Request $request)
    {
        $cacheKey = 'search_' . md5(json_encode($request->all()));

        return Cache::remember($cacheKey, 60, function () use ($request) {
            try {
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

                $results = $this->elasticsearch->search($params);

                return response()->json([
                    'data' => $results['data'],
                    'meta' => [
                        'total' => $results['total'],
                        'source' => 'elasticsearch'
                    ]
                ], 200);

            } catch (\Exception $e) {
                Log::error("Elasticsearch search failed: " . $e->getMessage());

                $fallbackProducts = Product::where('name', 'like', '%' . $request->get('q') . '%')
                    ->where('status', 'active')
                    ->paginate(10);

                return response()->json([
                    'data' => $fallbackProducts->items(),
                    'meta' => [
                        'total' => $fallbackProducts->total(),
                        'source' => 'mysql_fallback'
                    ]
                ], 200);
            }
        });
    }
}
