<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('cargos', function (Blueprint $table) {
            $table->date('date_load')->nullable()->after('unload_city');
            $table->date('date_unload')->nullable()->after('date_load');
        });
    }

    public function down()
    {
        Schema::table('cargos', function (Blueprint $table) {
            $table->dropColumn(['date_load', 'date_unload']);
        });
    }
};
