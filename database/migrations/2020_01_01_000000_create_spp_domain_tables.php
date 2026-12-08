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
        Schema::create('kelas', function (Blueprint $table) {
            $table->bigIncrements('id_kelas');
            $table->string('nama_kelas');
            $table->string('kompetensi_keahlian')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('spp', function (Blueprint $table) {
            $table->bigIncrements('id_spp');
            $table->string('tahun');
            $table->bigInteger('nominal');
            $table->bigInteger('total_perbulan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('petugas', function (Blueprint $table) {
            $table->bigIncrements('id_petugas');
            $table->string('nama_petugas');
            $table->string('username');
            $table->timestamps();
        });

        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_kelas')->nullable();
            $table->string('nisn')->nullable();
            $table->string('nis')->nullable();
            $table->string('nama');
            $table->string('jenis_kelamin')->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_telp')->nullable();
            $table->unsignedBigInteger('id_spp')->nullable();
            $table->timestamps();
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->bigIncrements('id_pembayaran');
            $table->unsignedBigInteger('id_petugas')->nullable();
            $table->string('nisn')->nullable();
            $table->date('tgl_bayar')->nullable();
            $table->string('bulan_dibayar')->nullable();
            $table->unsignedBigInteger('id_spp')->nullable();
            $table->bigInteger('jumlah_bayar')->nullable();
            $table->string('tahun_dibayar')->nullable();
            $table->string('keterangan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('siswa');
        Schema::dropIfExists('petugas');
        Schema::dropIfExists('spp');
        Schema::dropIfExists('kelas');
    }
};
