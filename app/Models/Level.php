<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'name',
        'description',
        'category_id'
    ];
    protected $primaryKey = 'level_id';
    protected $casts = [
        'created_at' => 'datetime',
    ];
    public function questions()
    {
        return $this->hasMany(Question::class, 'level_id', 'level_id');
    }
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }
}
