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
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->integer("nomor_meja");
            $table->enum('metode_bayar', ['tunai', 'qris']);
            $table->enum('status', ['baru', 'diproses', 'selesai', 'dibatalkan']);
            $table->decimal('subtotal', 12, 2);
            $table->decimal('service_charge', 12, 2);
            $table->decimal('pajak', 12, 2);
            $table->decimal('total', 12, 2);
            $table->dateTime('dibuatpada');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
