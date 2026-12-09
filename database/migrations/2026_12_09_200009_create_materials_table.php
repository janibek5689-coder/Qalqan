<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Материалдар каталогы (суретті жазбалар)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete(); // categories 1:N materials
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();      // авторы (психолог)
            $table->string('title');
            $table->string('summary', 300);
            $table->text('body');
            $table->string('scale')->nullable();      // қай шкалаға көмектеседі (ИИ ұсынымы үшін)
            $table->string('image')->nullable();
            $table->unsignedSmallInteger('read_minutes')->default(3);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
