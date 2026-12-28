<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KondisiProduk extends Model 
{
protected $table = 'kondisi_produk';

    protected $guarded = [];

    public function hasilProduksi(): BelongsTo
    {
        return $this->belongsTo(HasilProduksi::class, 'hasil_produksi_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pengolahanUlang(): HasMany
    {
        return $this->hasMany(PengolahanUlang::class, 'kondisi_produk_id');
    }
}