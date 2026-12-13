<?php

namespace App\Actions\Stock;

use App\Enums\StockOperationType;
use App\Models\StockOperation;
use App\Services\StockLedger;
use Illuminate\Support\Facades\DB;

final class SupplyStock
{
    public function __construct(private readonly StockLedger $ledger) {}

    public function execute(int $storeId, int $articleId, int $quantity, ?string $reason = null): StockOperation
    {
        return DB::transaction(function () use ($storeId, $articleId, $quantity, $reason) {
            $operation = StockOperation::create([
                'type' => StockOperationType::SUPPLY,
                'reason' => $reason,
            ]);

            $this->ledger->increase($operation, $storeId, $articleId, $quantity);

            return $operation->load('movements');
        }, attempts: 3);
    }
}