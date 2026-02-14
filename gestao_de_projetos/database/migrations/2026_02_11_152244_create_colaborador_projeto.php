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
        Schema::create('colaborador_projeto', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->foreignId("projeto_id")->constrained("projetos")->cascadeOnDelete();
            $table->foreignId("colaborador_id")->constrained("colaboradores")->cascadeOnDelete();

            $table->string("funcao");
            $table->date("data_entrada");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('colaborador_projeto');
    }
};
