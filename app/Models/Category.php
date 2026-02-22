<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'name',
        'description'
    ];
    protected $primaryKey = 'category_id';
    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function levels()
    {
        return $this->hasMany(Level::class, 'category_id', 'category_id');
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'category_id', 'category_id');
    }
}
