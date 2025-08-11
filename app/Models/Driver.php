<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','phone','nomor_lisensi','image'
    ];

    public function pesanan(){
        return $this->hasMany(Pesanan::class, 'driver_id', 'id');
    }
    
}
