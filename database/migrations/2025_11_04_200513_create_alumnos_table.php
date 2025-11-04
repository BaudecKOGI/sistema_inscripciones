<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumnos', function (Blueprint $table) {
            $table->id();
            $table->string('alumno');  // Nombre del alumno (equivalente a nombre de producto)
            $table->date('fecha');     // Fecha de inscripción
            $table->string('estado');  // Estado de la inscripción
            $table->string('imagen')->nullable();  // Imagen del alumno
            $table->unsignedBigInteger('curso_id');  // Relación con cursos (equivalente a categoria_id)
            $table->timestamps();
        });

        // Agregar clave foránea después de crear la tabla
        Schema::table('alumnos', function (Blueprint $table) {
            $table->foreign('curso_id')
                  ->references('curso_id')  // Referencia a curso_id en lugar de id
                  ->on('cursos')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('alumnos', function (Blueprint $table) {
            $table->dropForeign(['curso_id']);
        });
        
        Schema::dropIfExists('alumnos');
    }
};