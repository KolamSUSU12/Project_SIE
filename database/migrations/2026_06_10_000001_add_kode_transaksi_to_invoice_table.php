<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoice', function (Blueprint $table) {
            if (! Schema::hasColumn('invoice', 'kode_transaksi')) {
                $table->string('kode_transaksi', 64)->nullable()->after('status_invoice');
            }
        });
    }

    public function down(): void
    {
        Schema::table('invoice', function (Blueprint $table) {
            if (Schema::hasColumn('invoice', 'kode_transaksi')) {
                $table->dropColumn('kode_transaksi');
            }
        });
    }
};
