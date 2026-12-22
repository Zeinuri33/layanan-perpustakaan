<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_plagiasis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mahasiswa_id')->nullable();
            $table->unsignedBigInteger('dosen_id')->nullable();
            $table->unsignedBigInteger('dosen2_id')->nullable();
            $table->string('nama')->nullable();
            $table->string('judul')->nullable();
            $table->string('ket')->nullable();
            $table->string('file')->nullable();
            $table->integer('update_count')->default(1);
            $table->timestamps();

            $table->foreign('mahasiswa_id')->references('id')->on('mahasiswas')->nullOnDelete();
            $table->foreign('dosen_id')->references('id')->on('dosens')->nullOnDelete();
            $table->foreign('dosen2_id')->references('id')->on('dosens')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_plagiasis');
    }
};
