<?php

namespace App\Services;

use App\Enums\StockMovementType;
use App\Exceptions\Stock\InsufficientStockException;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\StockOperation;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use LogicException;

final class StockLedger
{
    public function increase(StockOperation $operation, int $storeId, int $articleId, int $quantity): StockMovement  
    {
        $this->guard($quantity);

        // 1. Crée la ligne si elle n'existe pas ; ne fait rien (et ne plante pas) sinon.
        Stock::query()->insertOrIgnore([
            'store_id' => $storeId,
            'article_id' => $articleId,
            'quantity' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Incrément relatif, exécuté par la base : quantity = quantity + N.
        Stock::query()
            ->forStoreAndArticle($storeId, $articleId)
            ->increment('quantity', $quantity);

        return $this->record($operation, $storeId, $articleId, StockMovementType::IN, $quantity);
    }

    public function decrease(StockOperation $operation, int $storeId, int $articleId, int $quantity): StockMovement
    {
        $this->guard($quantity);

        // Une seule requête : la vérification et l'écriture sont indivisibles.
        $affected = Stock::query()
            ->forStoreAndArticle($storeId, $articleId)
            ->where('quantity', '>=', $quantity)
            ->decrement('quantity', $quantity);

        if ($affected === 0) {
            throw new InsufficientStockException(
                $storeId, $articleId, $quantity, $this->currentQuantity($storeId, $articleId),
            );
        }

        return $this->record($operation, $storeId, $articleId, StockMovementType::OUT, $quantity);
    }

    private function record(
        StockOperation $operation,
        int $storeId,
        int $articleId,
        StockMovementType $type,
        int $quantity,
    ): StockMovement {
        return $operation->movements()->create([
            'store_id' => $storeId,
            'article_id' => $articleId,
            'type' => $type,
            'quantity' => $quantity,
            'stock_after' => $this->currentQuantity($storeId, $articleId),
        ]);
    }

    private function currentQuantity(int $storeId, int $articleId): int
    {
        return (int) Stock::query()->forStoreAndArticle($storeId, $articleId)->value('quantity');
    }

    private function guard(int $quantity): void
    {
        if (DB::transactionLevel() === 0) {
            throw new LogicException('StockLedger must be used inside a database transaction.');
        }

        if ($quantity < 1) {
            throw new InvalidArgumentException('Quantity must be strictly positive.');
        }
    }
}