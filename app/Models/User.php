<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;
    public $timestamps = false;
    protected $fillable = [ 
        'email',
        'role_id',
        'status'
    ];
    protected $casts = [
        'created_at' => 'datetime',
    ];
    protected $primaryKey = 'user_id';
    public function results()
    {
        return $this->hasMany(Result::class, 'user_id', 'user_id');
    } 
}
