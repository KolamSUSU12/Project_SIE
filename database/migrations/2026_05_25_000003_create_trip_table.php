<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trip', function (Blueprint $table) {
            $table->id('id_trip');
            $table->unsignedBigInteger('id_supir');
            $table->unsignedBigInteger('id_tarif');
            $table->date('tanggal_trip');
            $table->string('muatan');
            $table->decimal('biaya_trip', 15, 2);
            $table->enum('status_trip', ['rencana', 'berjalan', 'selesai', 'batal'])->default('rencana');
            $table->timestamps();

            $table->foreign('id_supir')
                ->references('id_supir')
                ->on('supir')
                ->cascadeOnDelete();

            $table->foreign('id_tarif')
                ->references('id_tarif')
                ->on('tarif')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trip');
    }
};
