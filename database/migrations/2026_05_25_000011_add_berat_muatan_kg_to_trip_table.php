<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trip', function (Blueprint $table) {
            $table->unsignedInteger('berat_muatan_kg')->nullable()->after('muatan');
        });
    }

    public function down(): void
    {
        Schema::table('trip', function (Blueprint $table) {
            $table->dropColumn('berat_muatan_kg');
        });
    }
};
