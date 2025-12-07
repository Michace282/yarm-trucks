<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('cargos', function (Blueprint $table) {
            $table->boolean('is_active')
                  ->default(true)
                  ->after('comment'); // или после нужного поля
        });
    }

    public function down(): void
    {
        Schema::table('cargos', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};
