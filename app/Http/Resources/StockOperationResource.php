<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockOperationResource extends JsonResource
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
            'type' => $this->type->value,
            'seller_id' => $this->seller_id,
            'reason' => $this->reason,
            'created_at' => $this->created_at?->toIso8601String(),
            'movements' => StockMovementResource::collection($this->whenLoaded('movements')),
        ];
    }
}
