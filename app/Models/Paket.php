<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    use HasFactory;
    use HasFactory;
    protected $fillable = [
        'keberangkatan',
        'tujuan',
        'waktu',
        'harga'
    ];
    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'paket_id', 'id');
    }
}

