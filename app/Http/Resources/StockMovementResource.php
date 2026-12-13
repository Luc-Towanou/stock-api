<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockMovementResource extends JsonResource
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
            'operation_id' => $this->operation_id,
            'operation_type' => $this->whenLoaded('operation', fn () => $this->operation->type->value),
            'seller_id' => $this->whenLoaded('operation', fn () => $this->operation->seller_id),
            'reason' => $this->whenLoaded('operation', fn () => $this->operation->reason),
            'store_id' => $this->store_id,
            'article_id' => $this->article_id,
            'type' => $this->type->value,
            'quantity' => $this->quantity,
            'stock_after' => $this->stock_after,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
