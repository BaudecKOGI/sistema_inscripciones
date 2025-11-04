@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Editar Curso</h2>

    <form action="{{ route('cursos.update', $curso->curso_id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="nombre" class="block text-gray-700 font-bold mb-2">Nombre del Curso</label>
            <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $curso->nombre) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            @error('nombre')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="creditos" class="block text-gray-700 font-bold mb-2">Créditos</label>
            <input type="number" name="creditos" id="creditos" value="{{ old('creditos', $curso->creditos) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            @error('creditos')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="imagen" class="block text-gray-700 font-bold mb-2">Imagen del Curso</label>
            <input type="file" name="imagen" id="imagen" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('imagen')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
            @if($curso->imagen)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $curso->imagen) }}" alt="Imagen actual" class="w-20 h-20 object-cover rounded">
                </div>
            @endif
        </div>

        <div class="mb-4">
            <label class="flex items-center">
                <input type="checkbox" name="activo" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" {{ old('activo', $curso->activo) ? 'checked' : '' }}>
                <span class="ml-2 text-gray-700">Curso activo</span>
            </label>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('cursos.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Cancelar
            </a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Actualizar Curso
            </button>
        </div>
    </form>
</div>
@endsection