<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Stock;
use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Stock>
 */
class StockFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'store_id' => Store::factory(),
            'article_id' => Article::factory(),
            'quantity' => 0,
            'low_stock_threshold' => null,
        ];
    }
   
    

    public function withQuantity(int $quantity): static
    {
        return $this->state(fn (array $attributes) => ['quantity' => $quantity]);
    }

    public function withThreshold(int $threshold): static
    {
        return $this->state(fn (array $attributes) => ['low_stock_threshold' => $threshold]);
    }
}
