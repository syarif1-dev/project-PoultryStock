<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable 
{
 use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'nama',
        'email',
        'username',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function penjualan(): HasMany
    {
        return $this->hasMany(Penjualan::class, 'user_id');
    }

    public function pengeluaranOperasional(): HasMany
    {
        return $this->hasMany(PengeluaranOperasional::class, 'user_id');
    }

    public function penerimaan(): HasMany
    {
        return $this->hasMany(Penerimaan::class, 'user_id');
    }
}
