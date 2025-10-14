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
        Schema::table('tarefas', function (Blueprint $table) {
            // Adiciona a coluna 'concluida' como um booleano, 
            // e define o valor padrão (default) como 'false' (0).
            $table->boolean('concluida')->default(false)->after('prazo'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tarefas', function (Blueprint $table) {
            // Remove a coluna 'concluida'.
            $table->dropColumn('concluida');
        });
    }
};