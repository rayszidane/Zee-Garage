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
        Schema::create('garages', function (Blueprint $table) {
            $table->id();
            $table->string('nama_cabang');      // 1. Nama Cabang Bengkel
            $table->string('kota');             // 2. Kota / Wilayah
            $table->text('alamat');             // 3. Alamat Lengkap
            $table->string('telepon');          // 4. Nomor Telepon / WA
            $table->string('jam_operasional');  // 5. Jam Operasional
            $table->string('spesialisasi');     // 6. Layanan Spesialisasi
            $table->string('gambar')->nullable(); // 7. URL / Path Foto Cabang
            $table->string('status')->default('Aktif'); // 8. Status Operasional
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('garages');
    }
};
