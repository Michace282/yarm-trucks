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
     Schema::create('cargos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id');
        $table->string('load_city');
        $table->string('unload_city');
    $table->string('distance')->nullable(); // km
    $table->string('weight')->nullable();
    $table->foreignId('platform_type_id')->nullable();
    $table->foreignId('loading_type_id')->nullable();
    $table->string('cargo_type')->nullable();
    $table->string('size')->nullable();
    $table->decimal('price', 12, 2)->nullable();
    $table->foreignId('price_unit_id')->nullable();
    $table->string('payment_type')->nullable();
    $table->text('comment')->nullable();
    $table->timestamps();
});
 }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cargos');
    }
};
