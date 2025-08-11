<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory,Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'img','address','phone','is_verified','otp','otp_expired_at'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'user_id', 'id');
    }
}

