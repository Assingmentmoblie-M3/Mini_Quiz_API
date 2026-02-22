<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuestionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
            'question_id' => $this->question_id,
            'question' => $this->question,
            'score' => $this->score,
            'level' => [
                'level_id' => $this->level->level_id,
                'level_name' => $this->level->name,
                'description' => $this->level->description,
                'created_at' => $this->level->created_at->format('Y-m-d H:i:s'),
            ],
            'category' => [
                'category_id' => $this->category->category_id,
                'category_name' => $this->category->name,
                'description' => $this->category->description,
                'created_at' => $this->category->created_at->format('Y-m-d H:i:s'),

            ]
        ]; parent::toArray($request);
    }
}
