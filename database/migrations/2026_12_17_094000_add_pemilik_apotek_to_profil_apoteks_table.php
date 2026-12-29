<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profil_apoteks', function (Blueprint $table) {
            $table->string('pemilik_apotek')->nullable()->after('nama_apotek');
        });
    }

    public function down(): void
    {
        Schema::table('profil_apoteks', function (Blueprint $table) {
            $table->dropColumn('pemilik_apotek');
        });
    }
};
