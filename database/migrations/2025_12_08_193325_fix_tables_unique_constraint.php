<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tables', function (Blueprint $table) {
            // --- INDEX LAMA (name) ---

            // 1. Cek dan Hapus index unique lama pada kolom 'name' saja
            // Index unik pada 'name' harus dihapus sebelum compound index dibuat.

            // Cara 1: Menggunakan dropUnique (Nama Index Default Laravel)
            // Ini akan berhasil jika nama index adalah 'tables_name_unique'
            $table->dropUnique(['name']);

            // Jika Cara 1 gagal, gunakan query raw SQL (hanya untuk MySQL/MariaDB)
            /*
            if (DB::getSchemaBuilder()->hasUniqueIndex('tables', ['name'])) {
                $table->dropUnique(['name']);
            }
            */

            // --- INDEX BARU (name, area) ---

            // 2. Tambahkan index unique baru pada kombinasi ('name', 'area')
            $table->unique(['name', 'area']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tables', function (Blueprint $table) {
            // Hapus index unique compound
            $table->dropUnique(['name', 'area']);

            // Kembalikan index unique hanya pada name
            // Ini disarankan jika Anda ingin roll back, dan sebelumnya memang ada index unique pada name.
            $table->unique('name');
        });
    }
};
