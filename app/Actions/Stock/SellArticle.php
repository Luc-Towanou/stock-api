<?php

namespace App\Actions\Stock;

use App\Enums\StockOperationType;
use App\Models\Seller;
use App\Models\StockOperation;
use App\Services\StockLedger;
use Illuminate\Support\Facades\DB;

final class SellArticle
{
    public function __construct(private readonly StockLedger $ledger) {}

    public function execute(
        int $storeId,
        int $articleId,
        int $sellerId,
        int $quantity,
        ?string $reason = null,
    ): StockOperation {
        return DB::transaction(function () use ($storeId, $articleId, $sellerId, $quantity, $reason) {
            Seller::query()->findOrFail($sellerId)->assertCanOperateIn($storeId);

            $operation = StockOperation::create([
                'type' => StockOperationType::SALE,
                'seller_id' => $sellerId,
                'reason' => $reason,
            ]);

            $this->ledger->decrease($operation, $storeId, $articleId, $quantity);

            return $operation->load('movements');
        }, attempts: 3);
    }
}