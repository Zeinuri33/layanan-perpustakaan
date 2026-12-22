<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_plagiasis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('layanan_plagiasi_id');
            $table->float('persentase')->nullable();
            $table->string('hasil')->nullable();
            $table->timestamps();

            $table->foreign('layanan_plagiasi_id')->references('id')->on('layanan_plagiasis')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_plagiasis');
    }
};
