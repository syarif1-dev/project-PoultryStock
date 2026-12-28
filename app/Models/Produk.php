<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model 
{
 protected $table = 'produk';

    protected $guarded = [];

    public function detailPenjualan(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class, 'produk_id');
    }

    public function stokProduk(): HasMany
    {
        return $this->hasMany(StokProduk::class, 'produk_id');
    }
}