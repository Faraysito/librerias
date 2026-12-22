<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // crea la tabla
    public function up(): void
    {
        Schema::create('libros', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('autor');
            $table->integer('precio');
            $table->boolean('estado')->default(true);
            $table->unsignedBigInteger('id_libreria');
            $table->foreign('id_libreria')->references('id')->on('librerias');
            $table->timestamps();
        });
    }

    // la borra si haces rollback
    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};