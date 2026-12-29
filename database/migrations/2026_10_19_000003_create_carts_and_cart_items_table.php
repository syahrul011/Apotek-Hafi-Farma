<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->unsignedInteger('stok')->default(50)->after('tersedia');
            $table->string('kemasan')->nullable()->after('stok'); // Misal: Strip 10 Kaplet, Botol 60ml
        });

        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained('carts')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produks')->cascadeOnDelete();
            $table->unsignedInteger('qty')->default(1);
            $table->decimal('harga_saat_ditambah', 15, 2)->nullable(); // Untuk mendeteksi perubahan harga
            $table->timestamps();

            $table->unique(['cart_id', 'produk_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn(['stok', 'kemasan']);
        });
    }
};
