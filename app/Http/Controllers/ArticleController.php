<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateArticleRequest;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ArticleController extends Controller
{
    //

    public function index(Request $request): AnonymousResourceCollection
    {
        $articles = Article::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->string('search').'%';
                $q->where(fn ($q) => $q->where('name', 'like', $term)
                                       ->orWhere('sku', 'like', $term));
            })
            ->orderBy('id')
            ->paginate($this->perPage($request));

        return ArticleResource::collection($articles);
    }

    public function store(CreateArticleRequest $request): JsonResponse
    {
        return ArticleResource::make(Article::create($request->validated()))->response()->setStatusCode(201);
    }
}
