<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'serial_number' => $this->serial_number,
            'description' => $this->description,
            'category_id' => $this->category_id,
            'inventory_status_id' => $this->inventory_status_id,
            'member_id' => $this->member_id,
            'quantity' => $this->quantity,
            'purchase_date' => $this->purchase_date?->format('Y-m-d'),
            'purchase_price' => $this->purchase_price,
            'notes' => $this->notes,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'inventory_status' => new InventoryStatusResource($this->whenLoaded('inventoryStatus')),
            'member' => new MemberResource($this->whenLoaded('member')),
            'images' => InventoryImageResource::collection($this->whenLoaded('images')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
