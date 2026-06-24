<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('muatan', function (Blueprint $table) {
            if (! Schema::hasColumn('muatan', 'id_supir')) {
                $table->unsignedBigInteger('id_supir')->nullable()->after('id_muatan');
                $table->foreign('id_supir')->references('id_supir')->on('supir')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('muatan', function (Blueprint $table) {
            if (Schema::hasColumn('muatan', 'id_supir')) {
                $table->dropForeign(['id_supir']);
                $table->dropColumn('id_supir');
            }
        });
    }
};
