<?php

namespace App\Exceptions\Stock;

use App\Exceptions\BusinessRuleViolation;

final class SameStoreTransferException extends BusinessRuleViolation
{
    public function __construct(public readonly int $storeId)
    {
        parent::__construct('Source and destination stores must be different.');
    }

    public function errorCode(): string
    {
        return 'same_store_transfer';
    }

    public function context(): array
    {
        return ['store_id' => $this->storeId];
    }
}
