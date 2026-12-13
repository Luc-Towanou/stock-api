<?php

namespace Tests\Feature\Stock;

use App\Actions\Stock\TransferStock;
use App\Enums\StockMovementType;
use App\Exceptions\Stock\InsufficientStockException;
use App\Exceptions\Stock\SameStoreTransferException;
use App\Models\Article;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\StockOperation;
use App\Models\Store;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransferStockTest extends TestCase
{
    use RefreshDatabase;

    private Store $source;
    private Store $destination;
    private Article $article;

    protected function setUp(): void
    {
        parent::setUp();

        $this->source = Store::factory()->create();
        $this->destination = Store::factory()->create();
        $this->article = Article::factory()->create();
    }

    public function test_transfer_moves_stock_and_records_two_movements_under_one_operation(): void
    {
        $this->givenStock($this->source, 10);
        $this->givenStock($this->destination, 2);

        $operation = $this->transfer(quantity: 4);

        $this->assertSame(6, $this->quantityIn($this->source));
        $this->assertSame(6, $this->quantityIn($this->destination));
        $this->assertCount(2, $operation->movements);

        $out = $operation->movements->first(fn ($m) => $m->type === StockMovementType::OUT);
        $in = $operation->movements->first(fn ($m) => $m->type === StockMovementType::IN);

        $this->assertSame([$this->source->id, 6], [$out->store_id, $out->stock_after]);
        $this->assertSame([$this->destination->id, 6], [$in->store_id, $in->stock_after]);
    }

    public function test_impossible_transfer_is_refused_and_changes_nothing(): void
    {
        $this->givenStock($this->source, 3);

        $this->assertThrows(fn () => $this->transfer(quantity: 5), InsufficientStockException::class);

        $this->assertSame(3, $this->quantityIn($this->source));
        $this->assertSame(0, Stock::where('store_id', $this->destination->id)->count());
        $this->assertSame(0, StockOperation::count());
        $this->assertSame(0, StockMovement::count());
    }

    public function test_transfer_to_the_same_store_is_refused(): void
    {
        $this->givenStock($this->source, 10);

        $this->assertThrows(
            fn () => app(TransferStock::class)->execute(
                sourceStoreId: $this->source->id,
                destinationStoreId: $this->source->id,
                articleId: $this->article->id,
                quantity: 1,
            ),
            SameStoreTransferException::class,
        );

        $this->assertSame(10, $this->quantityIn($this->source));
        $this->assertSame(0, StockOperation::count());
    }

    private function transfer(int $quantity): StockOperation
    {
        return app(TransferStock::class)->execute(
            sourceStoreId: $this->source->id,
            destinationStoreId: $this->destination->id,
            articleId: $this->article->id,
            quantity: $quantity,
        );
    }

    private function givenStock(Store $store, int $quantity): void
    {
        Stock::factory()->for($store)->for($this->article)->withQuantity($quantity)->create();
    }

    private function quantityIn(Store $store): int
    {
        return (int) Stock::forStoreAndArticle($store->id, $this->article->id)->value('quantity');
    }
}