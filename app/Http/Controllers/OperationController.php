<?php

namespace App\Http\Controllers;

use App\Actions\Stock\SellArticle;
use App\Actions\Stock\SupplyStock;
use App\Actions\Stock\TransferStock;
use App\Http\Requests\SaleRequest;
use App\Http\Requests\SupplyRequest;
use App\Http\Requests\TransferRequest;
use App\Http\Resources\StockOperationResource;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OperationController extends Controller
{
    //
        

    public function supply(SupplyRequest $request, Store $store, SupplyStock $action): JsonResponse
    {
        $data = $request->validated();
        $operation = $action->execute($store->id, $data['article_id'], $data['quantity'], $data['reason'] ?? null);

        return StockOperationResource::make($operation)->response()->setStatusCode(201);
    }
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
