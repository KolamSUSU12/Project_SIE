<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('muatan', function (Blueprint $table) {
            if (! Schema::hasColumn('muatan', 'tanggal_muatan')) {
                $table->date('tanggal_muatan')->nullable()->after('id_muatan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('muatan', function (Blueprint $table) {
            if (Schema::hasColumn('muatan', 'tanggal_muatan')) {
                $table->dropColumn('tanggal_muatan');
            }
        });
    }
};
