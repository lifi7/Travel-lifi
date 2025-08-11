<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rute extends Model
{
    use HasFactory;
    protected $fillable = [
        'keberangkatan',
        'tujuan',
        'waktu',
        'deskripsi',
        'harga'
    ];
    
    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'rute_id', 'id');
    }
}
