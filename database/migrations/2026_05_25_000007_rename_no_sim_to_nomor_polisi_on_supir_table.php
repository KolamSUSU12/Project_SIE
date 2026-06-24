<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('supir', 'no_sim') && ! Schema::hasColumn('supir', 'nomor_polisi')) {
            Schema::table('supir', function (Blueprint $table) {
                $table->renameColumn('no_sim', 'nomor_polisi');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('supir', 'nomor_polisi') && ! Schema::hasColumn('supir', 'no_sim')) {
            Schema::table('supir', function (Blueprint $table) {
                $table->renameColumn('nomor_polisi', 'no_sim');
            });
        }
    }
};
