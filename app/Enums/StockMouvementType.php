<?php
namespace App\Enums;
enum StockMouvementType: string {
    case SUPPLY = 'supply';
    case SALE = 'sale';
    case TRANSFER = 'transfer';

}