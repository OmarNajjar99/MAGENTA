<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OfferResource extends JsonResource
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
            'name' => $this->name,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'product_id' => $this->product_id,
            'old_price' => $this->old_price,
            'new_price' => $this->new_price,
            'promo_code' => $this->promo_code,
            'status' => $this->status,
            'type' => $this->type,
            'product' => $this->whenLoaded('product', fn() => [
                'id' => $this->product->id,
                'name' => $this->product->name,
                'image' => $this->when($this->product->relationLoaded('media'), $this->product->getFirstMedia('image'))
            ])
        ];
    }
}
