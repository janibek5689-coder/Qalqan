<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Сұрақтар банкі
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->string('text');
            $table->string('scale');                       // stress | emotion | fatigue | focus | team
            $table->boolean('reverse')->default(false);    // кері сұрақ: «келісемін» = нашар
            $table->boolean('critical')->default(false);   // сыни сұрақ: ең нашар жауап → назар аудару
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
