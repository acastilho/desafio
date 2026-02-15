<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Factories\ProductFactory;

class Product extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = ['sku', 'name', 'description', 'price', 'category', 'status'];

    protected $casts = [
        'price' => 'decimal:2',
    ];



// Dentro da classe Product
protected static function newFactory(): Factory
{
    return ProductFactory::new();
}
}