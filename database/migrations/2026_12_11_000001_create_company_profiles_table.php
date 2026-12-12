<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perusahaan');
            $table->string('tagline');
            $table->string('telepon');
            $table->string('email');
            $table->string('logo')->nullable();
            $table->text('alamat');
            $table->string('jam_operasional')->default('Senin - Sabtu: 08.00 - 18.00 WIB');
            $table->text('tentang');
            $table->text('visi');
            $table->text('misi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};
