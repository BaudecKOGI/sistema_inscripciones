@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Detalles del Alumno</h2>
        <a href="{{ route('alumnos.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Volver
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Información del Alumno -->
        <div>
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Información del Alumno</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-500">Nombre del Alumno</label>
                    <p class="mt-1 text-lg text-gray-900">{{ $alumno->alumno }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Curso Inscrito</label>
                    <p class="mt-1 text-lg text-gray-900">{{ $alumno->curso->nombre }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Fecha de Inscripción</label>
                    <p class="mt-1 text-lg text-gray-900">{{ $alumno->fecha }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Estado</label>
                    <p class="mt-1">
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            {{ $alumno->estado }}
                        </span>
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Créditos del Curso</label>
                    <p class="mt-1 text-lg text-gray-900">{{ $alumno->curso->creditos }}</p>
                </div>
            </div>
        </div>

        <!-- Imagen del Alumno -->
        <div>
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Foto del Alumno</h3>
            @if($alumno->imagen)
                <img src="{{ asset('storage/' . $alumno->imagen) }}" alt="Imagen del alumno" class="w-64 h-64 object-cover rounded-lg shadow-md mx-auto">
            @else
                <div class="w-64 h-64 bg-gray-200 rounded-lg flex items-center justify-center mx-auto">
                    <span class="text-gray-400 text-lg">No hay imagen disponible</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Información del Curso -->
    <div class="mt-8 p-6 bg-blue-50 rounded-lg">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Información del Curso</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-500">Nombre del Curso</label>
                <p class="mt-1 text-gray-900">{{ $alumno->curso->nombre }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-500">Créditos</label>
                <p class="mt-1 text-gray-900">{{ $alumno->curso->creditos }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-500">Estado del Curso</label>
                <p class="mt-1">
                    @if($alumno->curso->activo)
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            Activo
                        </span>
                    @else
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                            Inactivo
                        </span>
                    @endif
                </p>
            </div>
            <div>
                <a href="{{ route('cursos.show', $alumno->curso->curso_id) }}" class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                    Ver Detalles del Curso
                </a>
            </div>
        </div>
    </div>
</div>
@endsection