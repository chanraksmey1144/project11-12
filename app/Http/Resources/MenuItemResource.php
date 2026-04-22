<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => (float) $this->price,
            'image' => $this->image,
            'image_url' => $this->image_url,
            'is_featured' => (bool) $this->is_featured,
            'is_available' => (bool) $this->is_available,
            'preparation_time' => $this->preparation_time,
            'category' => CategoryResource::make($this->whenLoaded('category')),
            'created_at' => optional($this->created_at)->toISOString(),
        ];
    }
}
