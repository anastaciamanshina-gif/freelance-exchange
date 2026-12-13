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
         Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade'); // К какому заказу
            $table->foreignId('reviewer_id')->constrained('users')->onDelete('cascade'); // Кто оставил (заказчик)
            $table->foreignId('reviewee_id')->constrained('users')->onDelete('cascade'); // Кому оставили (фрилансер)
            $table->integer('rating'); // Оценка (1-5)
            $table->text('comment')->nullable(); // Текст отзыва
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
