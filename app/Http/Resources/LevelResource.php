<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LevelResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
            'level_id' => $this->level_id,
            'level_name' => $this->name,
            'description' => $this->description,
            'category' => [
                'category_id' => $this->category->category_id,
                'category_name' => $this->category->name,
                'description' => $this->category->description,
                'created_at' => $this->category->created_at->format('Y-m-d H:i:s'),
            ],
            'created_at' => $this->created_at,

        ]; parent::toArray($request);
    }
}
