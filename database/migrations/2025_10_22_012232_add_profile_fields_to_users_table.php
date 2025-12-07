<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // добавляем только новые поля
            if (!Schema::hasColumn('users', 'organization_name')) {
                $table->string('organization_name')->nullable()->after('org_type');
            }
            if (!Schema::hasColumn('users', 'phone_main')) {
                $table->string('phone_main')->nullable()->after('organization_name');
            }
            if (!Schema::hasColumn('users', 'phone_extra_1')) {
                $table->string('phone_extra_1')->nullable()->after('phone_main');
            }
            if (!Schema::hasColumn('users', 'phone_extra_2')) {
                $table->string('phone_extra_2')->nullable()->after('phone_extra_1');
            }
            if (!Schema::hasColumn('users', 'city')) {
                $table->string('city')->nullable()->after('country');
            }
            if (!Schema::hasColumn('users', 'legal_address')) {
                $table->text('legal_address')->nullable()->after('city');
            }
            if (!Schema::hasColumn('users', 'cargo_type')) {
                $table->string('cargo_type')->nullable()->after('legal_address');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'organization_name',
                'phone_main',
                'phone_extra_1',
                'phone_extra_2',
                'city',
                'legal_address',
                'cargo_type',
            ]);
        });
    }
};