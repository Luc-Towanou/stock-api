<?php

namespace App\Http\Controllers;

use App\Enums\StockMovementType;
use App\Http\Requests\ThresholdRequest;
use App\Http\Resources\StockMovementResource;
use App\Http\Resources\StockResource;
use App\Models\Article;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StockController extends Controller
{
    //

    
    public function index(Request $request, Store $store): AnonymousResourceCollection
    {
        $stocks = Stock::query()
            ->where('store_id', $store->id)
            ->when($request->filled('article_id'), fn ($q) => $q->where('article_id', $request->integer('article_id')))
            ->when($request->boolean('low_stock'), fn ($q) => $q->belowThreshold())
            ->with('article')
            ->orderBy('article_id')
            ->paginate($this->perPage($request));

        return StockResource::collection($stocks);
    }

    public function lowStock(Request $request): AnonymousResourceCollection
    {
        $stocks = Stock::query()
            ->belowThreshold()
            ->when($request->filled('store_id'), fn ($q) => $q->where('store_id', $request->integer('store_id')))
            ->with(['store', 'article'])
            ->orderBy('store_id')->orderBy('article_id')
            ->paginate($this->perPage($request));

        return StockResource::collection($stocks);
    }

    public function updateThreshold(ThresholdRequest $request, Store $store, Article $article): StockResource
    {
        $stock = Stock::firstOrCreate(['store_id' => $store->id, 'article_id' => $article->id], ['quantity' => 0]);
        $stock->update($request->validated());

        return StockResource::make($stock->load('article'));
    }

    public function movements(Request $request, Store $store, Article $article): AnonymousResourceCollection
    {
        $movements = StockMovement::query()
            ->where('store_id', $store->id)
            ->where('article_id', $article->id)
            ->when(
                StockMovementType::tryFrom((string) $request->query('type')),
                fn ($q, $type) => $q->where('type', $type)
            )
            ->with('operation')
            ->latest('id')
            ->paginate($this->perPage($request));

        return StockMovementResource::collection($movements);
    }

}
