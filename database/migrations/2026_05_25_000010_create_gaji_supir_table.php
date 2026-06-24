<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gaji_supir', function (Blueprint $table) {
            $table->id('id_gaji');
            $table->unsignedBigInteger('id_supir');
            $table->unsignedTinyInteger('bulan');
            $table->unsignedSmallInteger('tahun');
            $table->unsignedInteger('jumlah_trip')->default(0);
            $table->decimal('total_gaji', 15, 2);
            $table->date('tanggal_bayar')->nullable();
            $table->timestamps();

            $table->foreign('id_supir')
                ->references('id_supir')
                ->on('supir')
                ->cascadeOnDelete();

            $table->unique(['id_supir', 'bulan', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gaji_supir');
    }
};
