<?php

namespace App\Exceptions\Stock;

use App\Exceptions\BusinessRuleViolation;

final class InsufficientStockException extends BusinessRuleViolation
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public readonly int $storeId,
        public readonly int $articleId,
        public readonly int $requested,
        public readonly int $available,
    ) {
        
        parent::__construct("Insufficient stock: requested {$requested}, available {$available}.");
    }

    public function errorCode(): string
    {
        return 'insufficient_stock';
    }

    public function context(): array
    {
        return [
            'store_id' => $this->storeId,
            'article_id' => $this->articleId,
            'requested' => $this->requested,
            'available' => $this->available,
        ];
    }
}

