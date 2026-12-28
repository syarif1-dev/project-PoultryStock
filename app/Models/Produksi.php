<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produksi extends Model 
{
protected $table = 'produksi';

    protected $guarded = [];

    public function pemakaianBahanBaku(): HasMany
    {
        return $this->hasMany(PemakaianBahanBaku::class, 'produksi_id');
    }

    public function hasilProduksi(): HasMany
    {
        return $this->hasMany(HasilProduksi::class, 'produksi_id');
    }
}