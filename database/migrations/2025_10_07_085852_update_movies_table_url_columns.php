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
        Schema::table('movies', function (Blueprint $table) {
            // Change poster_url and trailer_url to TEXT to support longer URLs
            $table->text('poster_url')->nullable()->change();
            $table->text('trailer_url')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movies', function (Blueprint $table) {
            // Revert back to string (VARCHAR 255)
            $table->string('poster_url')->nullable()->change();
            $table->string('trailer_url')->nullable()->change();
        });
    }
};
