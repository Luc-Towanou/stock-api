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
