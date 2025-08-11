<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;
    protected $fillable = ['pesanan_id', 'nama_pengirim', 'no_pengirim', 'alamat_pengirim', 'nama_penerima', 'no_penerima', 'alamat_penerima', 'ukuran_paket'];
    public function pesanan()
    {

        return $this->belongsTo(Pesanan::class, 'pesanan_id', 'pesanan_id');
    }
}
