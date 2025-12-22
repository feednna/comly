<?php

namespace App\Http\Resources\Partners;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecDataResource extends JsonResource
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
            'text' => $this->text,
            'author_name' => $this->author_name,
            'author_job' => $this->author_job,
            'link' => $this->link,
        ];
    }
}
