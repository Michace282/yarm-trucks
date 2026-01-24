<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('chats', function (Blueprint $table) {
            $table->id();

            $table->integer('user_one_id');

            $table->integer('user_two_id');

            $table->integer('cargo_id');

            $table->integer('truckk_id');

            $table->timestamps();

            // один диалог между двумя юзерами
            $table->unique(['user_one_id', 'user_two_id', 'cargo_id', 'truckk_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chats');
    }
};