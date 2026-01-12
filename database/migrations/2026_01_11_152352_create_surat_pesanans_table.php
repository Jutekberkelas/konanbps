<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pemesan');
            $table->string('jabatan_pemesan');
            $table->string('paket_pekerjaan');
            $table->date('tanggal_pemesan');
            $table->text('alamat_pemesan');
            $table->string('nama_penyedia');
            $table->string('nama_wakil_penyedia');
            $table->text('alamat_penyedia');
            $table->date('tanggal_penyedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_pesanans');
    }
};