<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tarif', function (Blueprint $table) {
            $table->string('asal')->nullable()->after('id_tarif');
            $table->string('tujuan')->nullable()->after('asal');
            $table->decimal('tarif_perjalanan', 15, 2)->nullable()->after('tujuan');
            $table->text('keterangan')->nullable()->after('tarif_perjalanan');
        });

        foreach (DB::table('tarif')->get() as $tarif) {
            $parts = explode(' - ', (string) ($tarif->rute ?? ''), 2);

            DB::table('tarif')->where('id_tarif', $tarif->id_tarif)->update([
                'asal' => trim($parts[0] ?? ($tarif->rute ?? 'Unknown')),
                'tujuan' => trim($parts[1] ?? '-'),
                'tarif_perjalanan' => $tarif->harga ?? 0,
            ]);
        }

        Schema::table('tarif', function (Blueprint $table) {
            $table->dropColumn(['rute', 'harga']);
        });
    }

    public function down(): void
    {
        Schema::table('tarif', function (Blueprint $table) {
            $table->string('rute')->nullable();
            $table->decimal('harga', 15, 2)->nullable();
        });

        foreach (DB::table('tarif')->get() as $tarif) {
            DB::table('tarif')->where('id_tarif', $tarif->id_tarif)->update([
                'rute' => trim(($tarif->asal ?? '') . ' - ' . ($tarif->tujuan ?? '')),
                'harga' => $tarif->tarif_perjalanan ?? 0,
            ]);
        }

        Schema::table('tarif', function (Blueprint $table) {
            $table->dropColumn(['asal', 'tujuan', 'tarif_perjalanan', 'keterangan']);
        });
    }
};
