<?php

namespace App\Http\Resources\V1;

class TicketResource extends BaseResource
{
    public function toArray($request): array
    {
        return [
            'id'            => $this->id,
            'subject'       => $this->title,
            'status'        => $this->status,
            // Use the helper from BaseResource
            'created_at'    => $this->formatDate($this->created_at),
            'updated_at'    => $this->formatDate($this->updated_at),
            
            // Relations (Conditional Loading)
            // 'product' => new ProductResource($this->whenLoaded('product')),
            // 'policy'  => new PolicyResource($this->whenLoaded('policy')),
        ];
    }
}