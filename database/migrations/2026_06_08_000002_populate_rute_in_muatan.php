<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Set rute based on biaya_dropdown for existing records
        DB::table('muatan')->where('biaya_dropdown', 140000)->update(['rute' => 'Seimangke → Belawan (Rp 140/kg)']);
        DB::table('muatan')->where('biaya_dropdown', 62000)->update(['rute' => 'Seimangke → Kuwala Tanjung (Rp 62/kg)']);
    }

    public function down(): void
    {
        DB::table('muatan')->where('biaya_dropdown', 140000)->where('rute', 'Seimangke → Belawan (Rp 140/kg)')->update(['rute' => null]);
        DB::table('muatan')->where('biaya_dropdown', 62000)->where('rute', 'Seimangke → Kuwala Tanjung (Rp 62/kg)')->update(['rute' => null]);
    }
};
