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
        Schema::table('trucks', function (Blueprint $table) {
            $table->integer('max_length')->nullable();
            $table->integer('max_width')->nullable();
            $table->integer('max_height')->nullable();
        });

        Schema::table('cargos', function (Blueprint $table) {
            $table->integer('max_length')->nullable();
            $table->integer('max_width')->nullable();
            $table->integer('max_height')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
