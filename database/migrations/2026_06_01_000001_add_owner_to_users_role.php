<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add 'owner' to enum values for role
        DB::statement("ALTER TABLE `users` MODIFY `role` ENUM('owner','superadmin','admin','pimpinan') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `users` MODIFY `role` ENUM('superadmin','admin','pimpinan') NOT NULL");
    }
};
