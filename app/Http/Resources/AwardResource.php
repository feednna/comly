<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AwardResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'preview' => $this->preview ? asset($this->preview) : null,
            'image' => $this->image ? asset($this->image) : null,
            'sort' => $this->sort,
        ];
    }
}
