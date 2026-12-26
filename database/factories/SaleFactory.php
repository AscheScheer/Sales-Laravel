<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Sale;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sale>
 */
class SaleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'brand_id' => Brand::factory(),
            'product' => fake()->words(2, true),
            'sold_on' => today()->toDateString(),
            'quantity' => fake()->numberBetween(1, 10),
            'unit_price_cents' => fake()->numberBetween(100, 10000),
        ];
    }
}
