<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('tim_apotekers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profil_apotek_id')->constrained('profil_apoteks')->cascadeOnDelete();
            $table->string('nama');
            $table->string('jabatan');
            $table->string('no_sipa')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('tim_apotekers'); }
};
