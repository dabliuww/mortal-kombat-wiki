<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reinos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('nome_original')->nullable();
            $table->text('descricao');
            $table->integer('numero');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reinos');
    }
};
