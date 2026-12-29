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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_order', 30)->unique()->index();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama_penerima');
            $table->string('no_wa', 30);
            $table->text('alamat_pengiriman');
            $table->text('catatan')->nullable();
            $table->string('metode_pengiriman', 20)->default('instan'); // instan, pickup
            $table->decimal('ongkir', 15, 2)->default(0);
            $table->string('metode_pembayaran', 20)->default('qris'); // qris, va, cod
            $table->string('status_pembayaran', 30)->default('menunggu_pembayaran'); // menunggu_pembayaran, lunas, dibatalkan
            $table->string('status', 30)->default('menunggu_pembayaran'); // menunggu_pembayaran, verifikasi_apoteker, sedang_dikemas, sedang_dikirim, siap_diambil, selesai, dibatalkan
            $table->decimal('subtotal', 15, 2);
            $table->decimal('total_bayar', 15, 2);
            $table->string('bukti_pembayaran')->nullable();
            $table->text('catatan_apoteker')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produks')->cascadeOnDelete();
            $table->string('nama_produk');
            $table->string('kemasan')->nullable();
            $table->decimal('harga', 15, 2);
            $table->unsignedInteger('qty')->default(1);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
