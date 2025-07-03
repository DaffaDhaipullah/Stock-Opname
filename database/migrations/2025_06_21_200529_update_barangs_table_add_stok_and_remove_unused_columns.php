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
        Schema::table('barangs', function (Blueprint $table) {
            // Tambahkan kolom stok
            $table->integer('stok')->default(0)->after('merk_id');

            // Hapus kolom yang tidak dipakai
            $table->dropColumn(['kategori_id', 'deskripsi', 'lokasi_id']);
        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            // Tambahkan kembali kolom yang dihapus (jika rollback)
            $table->unsignedBigInteger('kategori_id')->nullable();
            $table->text('deskripsi')->nullable();
            $table->unsignedBigInteger('lokasi_id')->nullable();

            // Hapus kolom stok
            $table->dropColumn('stok');
        });
    }
};
