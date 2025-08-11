<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Armada extends Model
{
    use HasFactory;

    protected $fillable = [
        'image',
        'nama_armada',
        'jenis_tahun',
        'plat_nomor',
        'jumlah_kursi',
        'status',
    ];

   public function pesanan()
   {
       return $this->hasMany(Pesanan::class, 'armada_id', 'id');
   }

}
