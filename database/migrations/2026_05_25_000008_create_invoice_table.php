<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice', function (Blueprint $table) {
            $table->id('id_invoice');
            $table->unsignedBigInteger('id_trip');
            $table->date('tanggal_invoice');
            $table->decimal('total_tagihan', 15, 2);
            $table->enum('status_invoice', ['belum_lunas', 'lunas', 'batal'])->default('belum_lunas');
            $table->timestamps();

            $table->foreign('id_trip')
                ->references('id_trip')
                ->on('trip')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice');
    }
};
