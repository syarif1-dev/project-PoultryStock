<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengolahanUlang extends Model 
{
 protected $table = 'pengolahan_ulang';

    protected $guarded = [];

    public function kondisiProduk(): BelongsTo
    {
        return $this->belongsTo(KondisiProduk::class, 'kondisi_produk_id');
    }

    public function produkTujuan(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_tujuan_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}