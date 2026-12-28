
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Gabungkan seluruh stok berdasarkan produk
        $produkIds = DB::table('stok_produk')
            ->distinct()
            ->pluck('produk_id');

        foreach ($produkIds as $produkId) {

            $rows = DB::table('stok_produk')
                ->where('produk_id', $produkId)
                ->orderBy('id')
                ->get();

            if ($rows->isEmpty()) {
                continue;
            }

            $totalStok = $rows->sum(function ($row) {
                return (float) $row->jumlah_kg;
            });

            $idUtama = $rows->first()->id;

            DB::table('stok_produk')
                ->where('id', $idUtama)
                ->update([
                    'jumlah_kg' => $totalStok,
                    'updated_at' => now(),
                ]);

            $idDuplikat = $rows->skip(1)->pluck('id');

            if ($idDuplikat->isNotEmpty()) {
                DB::table('stok_produk')
                    ->whereIn('id', $idDuplikat)
                    ->delete();
            }
        }

        // Buat unique index baru terlebih dahulu
        Schema::table('stok_produk', function (Blueprint $table) {
            $table->unique('produk_id');
        });

        // Setelah itu hapus unique index lama
        Schema::table('stok_produk', function (Blueprint $table) {
            $table->dropUnique('stok_produk_produk_id_kualitas_unique');
        });

        // Hapus kolom kualitas
        Schema::table('stok_produk', function (Blueprint $table) {
            $table->dropColumn('kualitas');
        });
    }

    public function down(): void
    {
        // Kembalikan kolom kualitas
        Schema::table('stok_produk', function (Blueprint $table) {
            $table->enum('kualitas', ['normal', 'menurun'])
                ->default('normal')
                ->after('produk_id');
        });

        // Buat index gabungan terlebih dahulu
        Schema::table('stok_produk', function (Blueprint $table) {
            $table->unique(['produk_id', 'kualitas']);
        });

        // Baru hapus unique index produk_id
        Schema::table('stok_produk', function (Blueprint $table) {
            $table->dropUnique('stok_produk_produk_id_unique');
        });
    }
};

