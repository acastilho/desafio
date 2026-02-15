<?php

namespace App\Observers;

use App\Models\Product;
use App\Services\ElasticsearchService;

class ProductObserver
{
    public function __construct(protected ElasticsearchService $elasticsearchService) {}

    public function created(Product $product): void
    {
        $this->elasticsearchService->indexProduct($product);
    }

    public function updated(Product $product): void
    {
        $this->elasticsearchService->indexProduct($product);
    }

    public function deleted(Product $product): void
    {
        $this->elasticsearchService->deleteProduct($product);
    }
}