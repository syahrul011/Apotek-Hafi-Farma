<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambah kolom setelah 'name'
            $table->string('no_wa')->unique()->nullable()->after('name');
            $table->string('role')->default('pelanggan')->after('no_wa'); // pelanggan | admin (reserved)
            $table->boolean('aktif')->default(true)->after('role');
            $table->boolean('setuju_privasi')->default(false)->after('aktif');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['no_wa', 'role', 'aktif', 'setuju_privasi']);
        });
    }
};
