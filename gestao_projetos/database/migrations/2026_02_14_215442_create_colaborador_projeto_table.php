<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('colaborador_projeto', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            // Chaves com exclusão em cascata (item 4)
            $table->foreignId("projeto_id")->constrained("projetos")->cascadeOnDelete();
            $table->foreignId("colaborador_id")->constrained("colaboradores")->cascadeOnDelete();

            $table->string("funcao");
            $table->date("data_entrada");

            // Item 5: Restrição de unicidade para não duplicar colaborador no mesmo projeto
            $table->unique(['projeto_id', 'colaborador_id']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('colaborador_projeto');
    }
};