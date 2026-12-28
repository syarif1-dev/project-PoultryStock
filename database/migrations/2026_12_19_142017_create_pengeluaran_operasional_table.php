<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('pengeluaran_operasional', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
        $table->date('tanggal');
        $table->string('kategori', 100);
        $table->text('keterangan')->nullable();
        $table->decimal('jumlah', 14, 2);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('pengeluaran_operasional');
}
};
