<?php

namespace Database\Seeders;

use App\Actions\Stock\SupplyStock;
use App\Models\Article;
use App\Models\Stock;
use App\Models\StockOperation;
use App\Models\Store;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StockSeeder extends Seeder
{
    public function run(SupplyStock $supplyStock): void
    {
        if (StockOperation::query()->exists()) {
            return; // déjà seedé : re-fournir doublerait les quantités
        }

        $storeIds = Store::pluck('id', 'code');
        $articleIds = Article::pluck('id', 'sku');

        // [code magasin, sku, quantité, seuil d'alerte]
        $initialStocks = [
            ['NYC-01', 'TSH-001', 50, 10],
            ['NYC-01', 'MUG-001', 20, 5],
            ['NYC-01', 'BAG-001', 5, 10],   // sous le seuil : apparaîtra dans l'alerte
            ['NYC-01', 'BOT-001', 30, 8],
            ['LAX-01', 'TSH-001', 10, 10],  // pile au seuil : PAS en alerte (strictement sous)
            ['LAX-01', 'MUG-001', 40, 5],
        ];

        foreach ($initialStocks as [$storeCode, $sku, $quantity, $threshold]) {
            $storeId = $storeIds[$storeCode];
            $articleId = $articleIds[$sku];

            $supplyStock->execute($storeId, $articleId, $quantity, 'Initial demo supply');

            Stock::query()
                ->forStoreAndArticle($storeId, $articleId)
                ->update(['low_stock_threshold' => $threshold]);
        }
    }
}