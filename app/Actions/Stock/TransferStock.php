<?php

namespace App\Actions\Stock;

use App\Enums\StockOperationType;
use App\Exceptions\Stock\SameStoreTransferException;
use App\Models\Seller;
use App\Models\StockOperation;
use App\Services\StockLedger;
use Illuminate\Support\Facades\DB;

final class TransferStock
{
    public function __construct(private readonly StockLedger $ledger) {}

    public function execute(
        int $sourceStoreId,
        int $destinationStoreId,
        int $articleId,
        int $quantity,
        ?int $sellerId = null,
        ?string $reason = null,
    ): StockOperation {
        if ($sourceStoreId === $destinationStoreId) {
            throw new SameStoreTransferException($sourceStoreId);
        }

        return DB::transaction(function () use ($sourceStoreId, $destinationStoreId, $articleId, $quantity, $sellerId, $reason) {
            if ($sellerId !== null) {
                Seller::query()->findOrFail($sellerId)->assertCanOperateIn($sourceStoreId);
            }

            $operation = StockOperation::create([
                'type' => StockOperationType::TRANSFER,
                'seller_id' => $sellerId,
                'reason' => $reason,
            ]);

            $this->ledger->decrease($operation, $sourceStoreId, $articleId, $quantity);
            $this->ledger->increase($operation, $destinationStoreId, $articleId, $quantity);

            return $operation->load('movements');
        }, attempts: 3);
    }
}