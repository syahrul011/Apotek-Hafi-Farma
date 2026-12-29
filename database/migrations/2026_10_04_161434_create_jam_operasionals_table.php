<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('jam_operasionals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profil_apotek_id')->constrained('profil_apoteks')->cascadeOnDelete();
            $table->string('hari');
            $table->time('jam_buka')->nullable();
            $table->time('jam_tutup')->nullable();
            $table->boolean('libur')->default(false);
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('jam_operasionals'); }
};
