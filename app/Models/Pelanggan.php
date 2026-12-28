<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
     protected $table = 'pelanggan';

    protected $fillable = [
        'nama_perusahaan',
        'nama_pic',
        'no_telepon',
        'email',
        'alamat',
        'is_active',
    ];

    public function penjualan(): HasMany
    {
        return $this->hasMany(Penjualan::class, 'pelanggan_id');
    }

}
