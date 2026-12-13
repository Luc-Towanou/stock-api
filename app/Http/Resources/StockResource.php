<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        
        return [
            'id' => $this->id,
            'quantity' => $this->quantity,
            'low_stock_threshold' => $this->low_stock_threshold,
            'is_low' => $this->low_stock_threshold !== null && $this->quantity < $this->low_stock_threshold,
            'store' => StoreResource::make($this->whenLoaded('store')),
            'article' => ArticleResource::make($this->whenLoaded('article')),
        ];
    }
}
