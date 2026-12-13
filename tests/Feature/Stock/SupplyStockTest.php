<?php

namespace Tests\Feature\Stock;

use App\Actions\Stock\SupplyStock;
use App\Models\Article;
use App\Models\Stock;
use App\Models\Store;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplyStockTest extends TestCase
{
    use RefreshDatabase;

    public function test_supply_creates_the_stock_line_then_accumulates(): void
    {
        $store = Store::factory()->create();
        $article = Article::factory()->create();
        $supply = app(SupplyStock::class);

        $first = $supply->execute(storeId: $store->id, articleId: $article->id, quantity: 5);
        $second = $supply->execute(storeId: $store->id, articleId: $article->id, quantity: 7);

        $this->assertSame(1, Stock::count());
        $this->assertSame(12, Stock::first()->quantity);
        $this->assertSame(5, $first->movements->sole()->stock_after);
        $this->assertSame(12, $second->movements->sole()->stock_after);
    }
}