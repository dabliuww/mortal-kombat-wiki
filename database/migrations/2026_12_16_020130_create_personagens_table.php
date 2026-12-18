<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personagens', function (Blueprint $table) {
            $table->id();

            $table->string('nome');
            $table->string('nome_completo')->nullable();
            $table->string('imagem')->nullable();
            $table->string('reino')->nullable();
            $table->string('origem')->nullable();

            $table->text('historia')->nullable();
            $table->text('habilidades')->nullable();
            $table->text('golpes')->nullable();
            $table->text('finalizacoes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personagens');
    }
};
