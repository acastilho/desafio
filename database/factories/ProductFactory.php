<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * O nome do Model correspondente a esta factory.
     */
    protected $model = Product::class;

    /**
     * Define o estado padrão do modelo.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sku'         => strtoupper($this->faker->unique()->bothify('PROD-####-????')),
            'name'        => $this->faker->words(3, true),
            'description' => $this->faker->sentence(),
            'price'       => $this->faker->randomFloat(2, 10, 5000),
            'category'    => $this->faker->randomElement(['Eletrônicos', 'Móveis', 'Periféricos', 'Hardware']),
            'status'      => 'active',
        ];
    }
}