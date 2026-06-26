<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('surats', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('pengajuan_id');
            $table->string('keperluan')->nullable();
            $table->string('nama_usaha')->nullable();
            $table->json('tanggungan')->nullable();
            $table->string('rincian')->nullable();
            $table->string('keterangan')->nullable();
            $table->string('nama_pejabat')->nullable();
            $table->string('jabatan')->nullable();
            $table
                ->enum('status', ['menunggu', 'disetujui', 'ditolak'])
                ->default('menunggu')
                ->nullable();
            $table->string('alasan')->nullable();
            $table->string('no_kk')->nullable();
            $table->string('kepala_keluarga')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};
