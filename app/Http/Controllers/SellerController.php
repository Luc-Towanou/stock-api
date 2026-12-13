<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateSellerRequest;
use App\Http\Resources\SellerResource;
use App\Models\Seller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SellerController extends Controller
{
    //
    public function index(Request $request): AnonymousResourceCollection
    {
        $sellers = Seller::query()
            ->when($request->filled('store_id'), fn ($q) => $q->where('store_id', $request->integer('store_id')))
            ->when($request->has('is_active'), fn ($q) => $q->where('is_active', $request->boolean('is_active')))
            ->orderBy('id')
            ->paginate($this->perPage($request));

        return SellerResource::collection($sellers);
    }

    public function store(CreateSellerRequest $request): JsonResponse
    {
        return SellerResource::make(Seller::create($request->validated()))
            ->response()
            ->setStatusCode(201);
    }
}



