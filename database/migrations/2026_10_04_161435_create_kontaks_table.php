<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('kontaks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profil_apotek_id')->constrained('profil_apoteks')->cascadeOnDelete();
            $table->string('jenis');
            $table->string('nilai');
            $table->string('url')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('kontaks'); }
};
