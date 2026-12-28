<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HasilProduksi extends Model 
{
 protected $table = 'hasil_produksi';

    protected $guarded = [];

    public function produksi(): BelongsTo
    {
        return $this->belongsTo(Produksi::class, 'produksi_id');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function kondisiProduk(): HasMany
    {
        return $this->hasMany(KondisiProduk::class, 'hasil_produksi_id');
    }
}