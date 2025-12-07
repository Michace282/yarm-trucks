<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cargos', function (Blueprint $table) {
            $table->dateTime('date_load')->nullable()->change();
            $table->dateTime('date_unload')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('cargos', function (Blueprint $table) {
            $table->date('date_load')->nullable()->change();
            $table->date('date_unload')->nullable()->change();
        });
    }
};
