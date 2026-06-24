<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->unsignedBigInteger('id_invoice');
            $table->date('tanggal_bayar');
            $table->decimal('jumlah_bayar', 15, 2);
            $table->enum('metode_bayar', ['transfer', 'tunai', 'qris', 'lainnya']);
            $table->enum('status_bayar', ['pending', 'sukses', 'gagal', 'batal'])->default('pending');
            $table->timestamps();

            $table->foreign('id_invoice')
                ->references('id_invoice')
                ->on('invoice')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
