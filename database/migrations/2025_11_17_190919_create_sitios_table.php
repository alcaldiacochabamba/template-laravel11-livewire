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
        Schema::create('sitios', function (Blueprint $table) {
            $table->id();
            $table->text('codigo');
            $table->text('ubicacion')->nullable();
            $table->text('tipo')->nullable();
            $table->text('superficie')->nullable();
            $table->text('actividad')->nullable();
            $table->text('horario_funcionamiento')->nullable();
            $table->text('dias_funcionamiento')->nullable();
            $table->text('georeferencia')->nullable();
            $table->text('acera')->nullable();
            $table->text('sindicato')->nullable();
            $table->text('estado')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sitios');
    }
};
