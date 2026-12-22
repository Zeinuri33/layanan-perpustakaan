<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_plagiasinontas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('ket')->nullable();
            $table->string('kontak')->nullable();
            $table->string('petugas')->nullable();
            $table->string('judul');
            $table->string('file')->nullable();
            $table->string('hasil')->nullable();
            $table->float('persentase')->nullable();
            $table->integer('update_count')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_plagiasinontas');
    }
};
