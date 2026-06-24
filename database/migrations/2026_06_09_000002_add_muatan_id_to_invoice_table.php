<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoice', function (Blueprint $table) {
            if (! Schema::hasColumn('invoice', 'id_muatan')) {
                $table->unsignedBigInteger('id_muatan')->nullable()->after('id_trip');

                $table->foreign('id_muatan')
                    ->references('id_muatan')
                    ->on('muatan')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('invoice', function (Blueprint $table) {
            if (Schema::hasColumn('invoice', 'id_muatan')) {
                $table->dropForeign(['id_muatan']);
                $table->dropColumn('id_muatan');
            }
        });
    }
};
