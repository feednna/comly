<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdvantageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'items' => $this->items ?? [],
            'icon' => $this->icon ? asset($this->icon) : null,
            'image' => $this->image ? asset($this->image) : null,
            'sort' => $this->sort,
        ];
    }
}
