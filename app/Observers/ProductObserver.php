<?php

namespace App\Observers;

use App\Models\Product;
use App\Services\ElasticsearchService;

class ProductObserver
{
    protected $elasticservice;

    public function __construct(ElasticsearchService $elasticservice)
    {
        $this->elasticservice = $elasticservice;
    }

    public function saved(Product $product)
    {
        $this->elasticservice->indexProduct($product);
    }

    public function deleted(Product $product)
    {
        $this->elasticservice->deleteProduct($product);
    }
}
