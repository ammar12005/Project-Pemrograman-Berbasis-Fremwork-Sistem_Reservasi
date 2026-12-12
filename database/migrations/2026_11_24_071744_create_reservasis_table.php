<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservasis', function (Blueprint $table) {
        $table->id();
        $table->string('kode')->unique();
        $table->foreignId('lapangan_id')->constrained('lapangans')->cascadeOnDelete();
        $table->string('nama');
        $table->string('phone');
        $table->date('tanggal');
        $table->time('jam_mulai');
        $table->time('jam_selesai');
        $table->unsignedInteger('total');
        $table->string('status')->default('pending');
        $table->text('catatan')->nullable();
        $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};
