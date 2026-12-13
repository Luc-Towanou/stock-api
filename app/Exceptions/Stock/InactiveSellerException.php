<?php

namespace App\Exceptions\Stock;

use App\Exceptions\BusinessRuleViolation;

final class InactiveSellerException extends BusinessRuleViolation
{
    public function __construct(public readonly int $sellerId)
    {
        parent::__construct("Seller {$sellerId} is inactive.");
    }

    public function errorCode(): string
    {
        return 'seller_inactive';
    }

    public function context(): array
    {
        return ['seller_id' => $this->sellerId];
    }
}
