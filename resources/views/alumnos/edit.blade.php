@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Editar Alumno</h2>

    <form action="{{ route('alumnos.update', $alumno->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="alumno" class="block text-gray-700 font-bold mb-2">Nombre del Alumno</label>
            <input type="text" name="alumno" id="alumno" value="{{ old('alumno', $alumno->alumno) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            @error('alumno')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="curso_id" class="block text-gray-700 font-bold mb-2">Curso</label>
            <select name="curso_id" id="curso_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="">Seleccione un curso</option>
                @foreach($cursos as $curso)
                    <option value="{{ $curso->curso_id }}" {{ old('curso_id', $alumno->curso_id) == $curso->curso_id ? 'selected' : '' }}>{{ $curso->nombre }}</option>
                @endforeach
            </select>
            @error('curso_id')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="fecha" class="block text-gray-700 font-bold mb-2">Fecha de Inscripción</label>
            <input type="date" name="fecha" id="fecha" value="{{ old('fecha', $alumno->fecha) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            @error('fecha')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="estado" class="block text-gray-700 font-bold mb-2">Estado</label>
            <select name="estado" id="estado" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                <option value="">Seleccione un estado</option>
                <option value="Inscrito" {{ old('estado', $alumno->estado) == 'Inscrito' ? 'selected' : '' }}>Inscrito</option>
                <option value="En curso" {{ old('estado', $alumno->estado) == 'En curso' ? 'selected' : '' }}>En curso</option>
                <option value="Completado" {{ old('estado', $alumno->estado) == 'Completado' ? 'selected' : '' }}>Completado</option>
                <option value="Retirado" {{ old('estado', $alumno->estado) == 'Retirado' ? 'selected' : '' }}>Retirado</option>
            </select>
            @error('estado')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="imagen" class="block text-gray-700 font-bold mb-2">Imagen del Alumno</label>
            <input type="file" name="imagen" id="imagen" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('imagen')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
            @if($alumno->imagen)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $alumno->imagen) }}" alt="Imagen actual" class="w-20 h-20 object-cover rounded-full">
                </div>
            @endif
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('alumnos.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Cancelar
            </a>
            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                Actualizar Alumno
            </button>
        </div>
    </form>
</div>
@endsection