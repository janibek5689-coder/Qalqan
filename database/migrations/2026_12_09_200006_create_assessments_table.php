<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Бағалау нәтижелері (тест тапсыру)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // users 1:N assessments
            $table->foreignId('test_id')->constrained()->restrictOnDelete(); // tests 1:N assessments
            $table->unsignedTinyInteger('resilience_index');                // тұрақтылық индексі 0–100
            $table->string('level');                                        // high | medium | low
            $table->json('scale_scores');                                   // шкалалар бойынша %
            $table->json('flags')->nullable();                              // ескертулер
            $table->json('recommendations')->nullable();
            $table->boolean('needs_attention')->default(false);
            $table->string('status')->default('new');                      // new | reviewed
            $table->text('psychologist_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};
