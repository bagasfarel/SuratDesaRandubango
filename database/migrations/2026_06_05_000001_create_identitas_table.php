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
        Schema::create('identitas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->string('nik', 16)->unique();
            $table->string('nama', 100);
            $table->enum('gender', ['male', 'female', 'other']);
            $table->string('tempat_lahir', 50);
            $table->date('tanggal_lahir');
            $table->string('alamat');
            $table->string('agama');
            $table->enum('status', ['belum kawin', 'kawin']);
            $table->string('pekerjaan');
            $table->enum('kewarganegaraan', ['WNI', 'WNA']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('identitas');
    }
};
