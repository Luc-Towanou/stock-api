<?php
namespace App\Enums;
enum StockMovementType: string {
    case SUPPLY = 'supply';
    case SALE = 'sale';
    case TRANSFER = 'transfer';

}