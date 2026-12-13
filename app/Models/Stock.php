<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stock extends Model
{
    /** @use HasFactory<\Database\Factories\StockFactory> */
    use HasFactory;
    
    

    protected $fillable = ['store_id', 'article_id', 'quantity', 'low_stock_threshold'];
    protected function casts(): array
    {
        return [
            'quantity' => 'integer', 
            'low_stock_threshold' => 'integer'
            ];
    }

    /** Restreint la requête à la ligne de stock d'un couple magasin/article. */
    public function scopeForStoreAndArticle(Builder $query, int $storeId, int $articleId): Builder
    {
        return $query->where('store_id', $storeId)->where('article_id', $articleId);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    /** Stocks strictement sous leur seuil d'alerte. */
    public function scopeBelowThreshold(Builder $query): Builder
    {
        return $query->whereColumn('quantity', '<', 'low_stock_threshold');
    }
    
}
