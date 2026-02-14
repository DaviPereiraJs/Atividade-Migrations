<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tarefas', function (Blueprint $table) {
            $table->id();
            $table->string("titulo");
            $table->text("descricao")->nullable();
            
            // Item 7: Campo prioridade adicionado
            $table->string("prioridade")->default("normal"); 
            $table->timestamps();

            // Item 4: Exclusão do projeto remove tarefas
            $table->foreignId("projeto_id")->constrained("projetos")->cascadeOnDelete();
            
            // Item 4: Exclusão do colaborador BLOQUEADA se tiver tarefas
            $table->foreignId("colaborador_id")->constrained("colaboradores")->restrictOnDelete();
        });
    }
    public function down(): void {
        Schema::dropIfExists('tarefas');
    }
};