<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user');                                  // user | admin (психолог)
            $table->string('rank')->nullable();                                      // әскери атағы
            $table->foreignId('unit_id')->nullable()->constrained()->nullOnDelete(); // units 1:N users
            $table->string('avatar')->nullable();                                    // профиль суреті
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('unit_id');
            $table->dropColumn(['role', 'rank', 'avatar']);
        });
    }
};
