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
        Schema::create('concerts', function (Blueprint $table) {
            $table->id();
            $table->string('title');        // Название концерта
            $table->string('type');         // Тип (рэп, балет и т.д.)
            $table->text('description');    // Краткое описание
            $table->text('modal_description')->nullable(); // Подробное описание для модалки
            $table->string('image')->nullable(); // Путь к изображению
            $table->date('date');           // Дата концерта
            $table->timestamps();           // created_at и updated_at
            $table->softDeletes();          // deleted_at для мягкого удаления
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('concerts');
    }
};
