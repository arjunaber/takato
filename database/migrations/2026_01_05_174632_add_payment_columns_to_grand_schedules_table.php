<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('grand_schedules', function (Blueprint $table) {
            // Status pembayaran: unpaid, downpay, paid
            $table->enum('payment_status', ['unpaid', 'downpay', 'paid'])->default('unpaid')->after('status');
            // Path foto bukti transfer
            $table->string('transfer_proof')->nullable()->after('payment_status');
        });
    }

    public function down()
    {
        Schema::table('grand_schedules', function (Blueprint $table) {
            $table->dropColumn(['payment_status', 'transfer_proof']);
        });
    }
};
