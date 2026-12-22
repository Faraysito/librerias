<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // crea la tabla
    public function up(): void
    {
        Schema::create('librerias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('direccion');
            $table->timestamps();
        });
    }

    // la borra si haces rollback
    public function down(): void
    {
        Schema::dropIfExists('librerias');
    }
};