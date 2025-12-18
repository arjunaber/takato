<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Pastikan ini ada

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Perintah SQL murni untuk mengubah kolom tanpa menghapus data
        // Kita menambahkan 'event' ke dalam daftar ENUM
        DB::statement("ALTER TABLE grand_schedules MODIFY COLUMN status ENUM('available', 'booked', 'event') NOT NULL DEFAULT 'available'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // (Opsional) Jika di-rollback, ubah dulu data 'event' jadi 'available' agar tidak error
        DB::table('grand_schedules')->where('status', 'event')->update(['status' => 'available']);

        // Kembalikan ke definisi awal
        DB::statement("ALTER TABLE grand_schedules MODIFY COLUMN status ENUM('available', 'booked') NOT NULL DEFAULT 'available'");
    }
};
