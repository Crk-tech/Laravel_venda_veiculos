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
        Schema::create('veiculos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('marca_id')->constrained();
            $table->foreignId('modelo_id')->constrained();
            $table->foreignId('cor_id')->constrained('cores');
            $table->year('ano');
            $table->integer('quilometragem');
            $table->decimal('valor', 10, 2);
            $table->text('descricao')->nullable();
            $table->string('foto_principal');
            $table->string('foto_dois');
            $table->string('foto_tres');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('veiculos');
    }
};
