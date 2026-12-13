<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateStoreRequest;
use App\Http\Resources\StoreResource;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StoreController extends Controller
{
    //
    public function index(Request $request): AnonymousResourceCollection
    {
        return StoreResource::collection(Store::query()->orderBy('id')->paginate($this->perPage($request)));
    }

    public function store(CreateStoreRequest $request): JsonResponse
    {
        return StoreResource::make(Store::create($request->validated()))->response()->setStatusCode(201);
    }
}
