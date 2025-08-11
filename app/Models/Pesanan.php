<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{   use HasFactory;
    protected $primaryKey = 'pesanan_id'; 
    public $incrementing = false;
    protected $keyType = 'string'; 

    protected $fillable = [
        'pesanan_id',
        'user_id',
        'rute_id',
        'driver_id',
        'armada_id',
        'paket_id',
        'keberangkatan',
        'tujuan',
        'waktu_keberangkatan',
        'status',
        'total_harga',
        'payment_status',
        'payment_method',
        'book_date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
    
    public function armada()
    {
        return $this->belongsTo(Armada::class);
    }
    

    public function rute()
    {
        return $this->belongsTo(Rute::class);
    }

    public function paket()
    {
        return $this->belongsTo(Paket::class);
    }

    public function pelanggan()
    {
        return $this->hasMany(Pelanggan::class, 'pesanan_id', 'pesanan_id');
    }

    public function barang()
    {
        return $this->hasOne(Barang::class, 'pesanan_id', 'pesanan_id');
    }

}