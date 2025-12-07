<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('cargos', function (Blueprint $table) {
            $table->date('available_from')->nullable()->after('date_unload');
        });
    }

    public function down()
    {
        Schema::table('cargos', function (Blueprint $table) {
            $table->dropColumn('available_from');
        });
    }
};
