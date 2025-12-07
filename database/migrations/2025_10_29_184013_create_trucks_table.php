<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('trucks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('brand');                  // Марка авто
            $table->string('plate_number');           // Номер машины
            $table->foreignId('platform_type_id')->nullable()->constrained('platform_types'); // Тип платформы
            $table->string('loading_type')->nullable(); // Задняя / боковая / верхняя / любая
            $table->decimal('capacity', 8, 2)->nullable(); // Грузоподъёмность
            $table->decimal('volume', 8, 2)->nullable();   // Объём
            $table->string('max_size')->nullable();        // Максимальный размер погрузки
            $table->text('comment')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trucks');
    }
};