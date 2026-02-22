<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AnswerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
            'answer_id' => $this->answer_id,
            'question' => [
                'question_id' => $this->question->question_id,
                'question_name' => $this->question->question,
            ],
            'answer_a' => $this->answer_a,
            'answer_b' => $this->answer_b,
            'answer_c' => $this->answer_c,
            'answer_d' => $this->answer_d,
            'is_correct' => $this->correct_options
        ]; 
        parent::toArray($request);
            
 
    }
}
