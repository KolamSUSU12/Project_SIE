<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('muatan', function (Blueprint $table) {
            $table->id('id_muatan');
            $table->integer('tonase_muat')->default(0);
            $table->integer('tonase_bongkar')->default(0);
            $table->integer('susut')->default(0);
            $table->integer('biaya_dropdown');
            $table->decimal('ongkos_angkut', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('muatan');
    }
};
