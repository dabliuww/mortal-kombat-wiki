<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('personagens', function (Blueprint $table) {
            $table->text('biografia')->nullable();
            $table->string('afinidade')->nullable();
            $table->string('rival')->nullable();
            $table->text('aparicoes')->nullable();
            $table->string('cor', 7)->default('#d64a52');
        });
    }

    public function down(): void
    {
        Schema::table('personagens', function (Blueprint $table) {
            $table->dropColumn([
                'biografia',
                'afinidade',
                'rival',
                'aparicoes',
                'cor',
            ]);
        });
    }
};
