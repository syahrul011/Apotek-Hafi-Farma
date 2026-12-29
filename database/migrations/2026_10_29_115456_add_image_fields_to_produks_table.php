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
        Schema::table('produks', function (Blueprint $table) {
            $table->string('image_path')->nullable()->after('gambar');
            $table->string('image_alt')->nullable()->after('image_path');
            $table->text('image_source_url')->nullable()->after('image_alt');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn(['image_path', 'image_alt', 'image_source_url']);
        });
    }
};
