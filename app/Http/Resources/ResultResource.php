<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResultResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'result_id' => $this->result_id,
            'user' => $this->user ? [
                'user_id' => $this->user->user_id,
                'user_email' => $this->user->email,
            ] : null,

            'category' => $this->category ? [
                'category_id' => $this->category->category_id,
                'category_name' => $this->category->name,
            ] : null,

            'total_score' => $this->total_score
        ];
        parent::toArray($request);
    }
}
