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
            // Adiciona a coluna 'user_id' como uma foreign key, 
            // unsigned big integer, e faz com que referencie a coluna 'id' na tabela 'users'.
            $table->foreignId('user_id')->constrained()->after('id'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tarefas', function (Blueprint $table) {
            // Remove a foreign key e a coluna
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};