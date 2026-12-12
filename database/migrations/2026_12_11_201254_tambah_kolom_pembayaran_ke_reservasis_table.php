<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            // belum_bayar, lunas, gagal, kedaluwarsa
            $table->string('status_bayar', 20)->default('belum_bayar');
            $table->string('order_id')->nullable();
            $table->string('snap_token')->nullable();
            $table->string('metode_bayar')->nullable();
            $table->timestamp('dibayar_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('reservasis', function (Blueprint $table) {
            $table->dropColumn([
                'status_bayar',
                'order_id',
                'snap_token',
                'metode_bayar',
                'dibayar_pada',
            ]);
        });
    }
};
