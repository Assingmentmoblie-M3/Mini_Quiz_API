<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'answer_id';
    protected $fillable = [
        'question_id',
        'answer_a',
        'answer_b',
        'answer_c',
        'answer_d',
        'correct_options'
    ];
    protected $casts = [
        'created_at' => 'datetime',
    ];
    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id', 'question_id');
    }
}
