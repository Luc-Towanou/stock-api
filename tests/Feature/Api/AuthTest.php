<?php

namespace Tests\Feature\Api;

use App\Actions\Stock\SellArticle;
use App\Actions\Stock\TransferStock;
use App\Http\Requests\SaleRequest;
use App\Http\Requests\TransferRequest;
use App\Http\Resources\StockOperationResource;
use App\Models\Seller;
use App\Models\Store;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\JsonResponse;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

     public function sale(SaleRequest $request, Store $store, SellArticle $action): JsonResponse
    {
        $data = $request->validated();
        $operation = $action->execute(
            $store->id, $data['article_id'], $request->user()->id, $data['quantity'], $data['reason'] ?? null
        );

        return StockOperationResource::make($operation)->response()->setStatusCode(201);
    }

    public function transfer(TransferRequest $request, TransferStock $action): JsonResponse
    {
        $data = $request->validated();
        $operation = $action->execute(
            $data['source_store_id'], $data['destination_store_id'], $data['article_id'],
            $data['quantity'], $request->user()->id, $data['reason'] ?? null
        );

        return StockOperationResource::make($operation)->response()->setStatusCode(201);
    }
}