<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cargos', function (Blueprint $table) {

            // 📌 Единый статус груза
            $table->string('cargo_status', 32)
                ->default('active')
                ->after('is_archived')
                ->comment('active, booked, waiting_load, loading, in_transit, unloading, delivered, stopped, overload, re_hooking, re_hooked, customs, customs_cleared');

            // 📌 Кто предложил машину (перевозчик)
            $table->integer('booked_by_user_id')
                ->nullable()
                ->after('cargo_status');

            // 📌 Какая машина предложена
            $table->integer('booked_truck_id')
                ->nullable()
                ->after('booked_by_user_id');

            // 📌 Когда был букет
            $table->timestamp('booked_at')
                ->nullable()
                ->after('booked_truck_id');
        });
    }

    public function down(): void
    {
        Schema::table('cargos', function (Blueprint $table) {
            $table->dropColumn([
                'cargo_status',
                'booked_by_user_id',
                'booked_truck_id',
                'booked_at',
            ]);
        });
    }
};