<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('supir', function (Blueprint $table) {
            $table->integer('kapasitas_truk')->nullable()->after('nomor_polisi');
        });
    }

    public function down(): void
    {
        Schema::table('supir', function (Blueprint $table) {
            $table->dropColumn('kapasitas_truk');
        });
    }
};
