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
        Schema::create('reservations', function (Blueprint $table) {
    $table->id();
    $table->string('code')->unique()->nullable();

    $table->foreignId('user_id')
          ->constrained()
          ->cascadeOnDelete();

    $table->foreignId('restaurant_id')
          ->constrained()
          ->cascadeOnDelete();

    $table->foreignId('table_id')
          ->constrained('tables')
          ->cascadeOnDelete();

    $table->date('date');
    $table->string('time', 5);
    $table->integer('guests');
    $table->string('status')->default('pending');
    $table->text('notes')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
