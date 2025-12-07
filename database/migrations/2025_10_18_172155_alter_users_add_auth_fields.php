<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // верификация email
            if (!Schema::hasColumn('users', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable()->after('email');
            }

            // статус пользователя: active / deactivated
            if (!Schema::hasColumn('users', 'status')) {
                $table->enum('status', ['active', 'deactivated'])->default('active')->after('email_verified_at');
            }

            // тип организации при регистрации
            if (!Schema::hasColumn('users', 'org_type')) {
                $table->enum('org_type', ['shipper', 'carrier'])->nullable()->after('status');
            }

            // страна (из списка Европы и СНГ)
            if (!Schema::hasColumn('users', 'country')) {
                $table->string('country', 100)->nullable()->after('org_type');
            }

            // мягкое удаление (deleted_at)
            if (!Schema::hasColumn('users', 'deleted_at')) {
                $table->softDeletes()->after('remember_token');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['email_verified_at', 'status', 'org_type', 'country', 'deleted_at']);
        });
    }
};