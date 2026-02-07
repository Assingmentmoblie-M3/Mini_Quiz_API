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
                'id' => $this->category->category_id,
                'name' => $this->category_name
            ]

        ]; parent::toArray($request);
    }
}
