<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('supir', function (Blueprint $table) {
            if (! Schema::hasColumn('supir', 'alamat')) {
                $table->text('alamat')->nullable()->after('no_hp');
            }
            if (! Schema::hasColumn('supir', 'nomor_polisi') && ! Schema::hasColumn('supir', 'no_sim')) {
                $table->string('nomor_polisi', 20)->nullable()->after('alamat');
            }
            if (! Schema::hasColumn('supir', 'status')) {
                $table->enum('status', ['aktif', 'nonaktif'])->default('aktif')->after(
                    Schema::hasColumn('supir', 'nomor_polisi') ? 'nomor_polisi' : 'alamat'
                );
            }
        });
    }

    public function down(): void
    {
        Schema::table('supir', function (Blueprint $table) {
            $columns = array_filter([
                Schema::hasColumn('supir', 'alamat') ? 'alamat' : null,
                Schema::hasColumn('supir', 'nomor_polisi') ? 'nomor_polisi' : null,
                Schema::hasColumn('supir', 'no_sim') ? 'no_sim' : null,
                Schema::hasColumn('supir', 'status') ? 'status' : null,
            ]);
            $table->dropColumn($columns);
        });
    }
};
