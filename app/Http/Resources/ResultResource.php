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
        return[
            'result_id' => $this->result_id,
            'user_email' => $this->user->email,
            'category_name' => $this->category->name,
            'total_score' => $this->total_score
        ]; parent::toArray($request);
    }
}
