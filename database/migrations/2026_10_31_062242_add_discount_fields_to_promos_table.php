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
        Schema::table('promos', function (Blueprint $table) {
            $table->string('kode_promo')->nullable()->unique()->after('judul');
            $table->decimal('diskon_nominal', 12, 2)->default(0)->after('kode_promo');
            $table->unsignedInteger('diskon_persen')->default(0)->after('diskon_nominal');
            $table->decimal('min_belanja', 12, 2)->default(0)->after('diskon_persen');
            $table->boolean('aktif')->default(true)->after('min_belanja');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('kode_promo')->nullable()->after('catatan');
            $table->decimal('diskon', 12, 2)->default(0)->after('subtotal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('promos', function (Blueprint $table) {
            $table->dropColumn(['kode_promo', 'diskon_nominal', 'diskon_persen', 'min_belanja', 'aktif']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['kode_promo', 'diskon']);
        });
    }
};
