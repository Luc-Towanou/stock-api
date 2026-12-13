<?php

namespace Tests\Feature\Stock;

use App\Actions\Stock\SellArticle;
use App\Enums\StockMovementType;
use App\Enums\StockOperationType;
use App\Exceptions\Stock\InactiveSellerException;
use App\Exceptions\Stock\InsufficientStockException;
use App\Exceptions\Stock\SellerNotInStoreException;
use App\Models\Article;
use App\Models\Seller;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\StockOperation;
use App\Models\Store;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SellArticleTest extends TestCase
{
    use RefreshDatabase;

    private Store $store;
    private Article $article;
    private Seller $seller;

    protected function setUp(): void
    {
        parent::setUp();

        $this->store = Store::factory()->create();
        $this->article = Article::factory()->create();
        $this->seller = Seller::factory()->for($this->store)->create();
    }

    public function test_sale_decreases_stock_and_records_the_movement(): void
    {
        $this->givenStock(10);

        $operation = $this->sell($this->seller, quantity: 4);

        $this->assertSame(6, $this->currentQuantity());
        $this->assertSame(StockOperationType::SALE, $operation->type);
        $this->assertSame($this->seller->id, $operation->seller_id);

        $movement = $operation->movements->sole();
        $this->assertSame(StockMovementType::OUT, $movement->type);
        $this->assertSame(4, $movement->quantity);
        $this->assertSame(6, $movement->stock_after);
    }

    public function test_sale_is_refused_when_quantity_exceeds_stock(): void
    {
        $this->givenStock(3);

        $this->assertThrows(fn () => $this->sell($this->seller, quantity: 4), InsufficientStockException::class);

        $this->assertSame(3, $this->currentQuantity());
        $this->assertNothingWasRecorded();
    }

    public function test_sale_is_refused_when_the_store_has_no_stock_line(): void
    {
        $this->assertThrows(fn () => $this->sell($this->seller, quantity: 1), InsufficientStockException::class);

        $this->assertNothingWasRecorded();
    }

    public function test_sale_is_refused_for_a_seller_of_another_store(): void
    {
        $this->givenStock(10);
        $foreignSeller = Seller::factory()->create(); // son propre magasin

        $this->assertThrows(fn () => $this->sell($foreignSeller, quantity: 1), SellerNotInStoreException::class);

        $this->assertSame(10, $this->currentQuantity());
        $this->assertNothingWasRecorded();
    }

    public function test_sale_is_refused_for_an_inactive_seller(): void
    {
        $this->givenStock(10);
        $inactive = Seller::factory()->for($this->store)->inactive()->create();

        $this->assertThrows(fn () => $this->sell($inactive, quantity: 1), InactiveSellerException::class);

        $this->assertSame(10, $this->currentQuantity());
        $this->assertNothingWasRecorded();
    }

    private function sell(Seller $seller, int $quantity): StockOperation
    {
        return app(SellArticle::class)->execute(
            storeId: $this->store->id,
            articleId: $this->article->id,
            sellerId: $seller->id,
            quantity: $quantity,
        );
    }

    private function givenStock(int $quantity): void
    {
        Stock::factory()->for($this->store)->for($this->article)->withQuantity($quantity)->create();
    }

    private function currentQuantity(): int
    {
        return (int) Stock::forStoreAndArticle($this->store->id, $this->article->id)->value('quantity');
    }

    private function assertNothingWasRecorded(): void
    {
        $this->assertSame(0, StockOperation::count());
        $this->assertSame(0, StockMovement::count());
    }
}