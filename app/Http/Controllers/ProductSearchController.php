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
        $query = $request->input('query');
        $cacheKey = "search_results_" . md5($query);

        return Cache::remember($cacheKey, 60, function () use ($query) {
            $results = $this->elasticsearch->search($query);
            
            // Se o retorno já for um array (como no nosso Mock do teste), 
            // apenas retornamos ele.
            return is_array($results) ? $results : $results->asArray();
        });
    }
}
