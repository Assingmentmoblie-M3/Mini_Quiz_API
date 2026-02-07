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
            'level' => [
                'id' => $this->level->level_id,
                'level_name' => $this->level_name
            ],
            'category' => [
                'id' => $this->category->category_id,
                'category_name' => $this->category_name
            ]
        ]; parent::toArray($request);
    }
}
