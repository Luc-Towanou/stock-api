<?php

namespace App\Exceptions\Stock;

use App\Exceptions\BusinessRuleViolation;

final class SellerNotInStoreException extends BusinessRuleViolation
{
    public function __construct(public readonly int $sellerId, public readonly int $storeId)
    {
        parent::__construct("Seller {$sellerId} does not belong to store {$storeId}.");
    }

    public function errorCode(): string
    {
        return 'seller_not_in_store';
    }

    public function context(): array
    {
        return ['seller_id' => $this->sellerId, 'store_id' => $this->storeId];
    }
}