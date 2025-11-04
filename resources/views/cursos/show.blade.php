@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Detalles del Curso</h2>
        <a href="{{ route('cursos.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Volver
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Información del Curso -->
        <div>
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Información del Curso</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-500">Nombre del Curso</label>
                    <p class="mt-1 text-lg text-gray-900">{{ $curso->nombre }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Créditos</label>
                    <p class="mt-1 text-lg text-gray-900">{{ $curso->creditos }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Estado</label>
                    <p class="mt-1">
                        @if($curso->activo)
                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Activo
                            </span>
                        @else
                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                Inactivo
                            </span>
                        @endif
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">Total de Alumnos</label>
                    <p class="mt-1 text-lg text-gray-900">{{ $curso->alumnos->count() }} alumnos</p>
                </div>
            </div>
        </div>

        <!-- Imagen del Curso -->
        <div>
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Imagen del Curso</h3>
            @if($curso->imagen)
                <img src="{{ asset('storage/' . $curso->imagen) }}" alt="Imagen del curso" class="w-full h-64 object-cover rounded-lg shadow-md">
            @else
                <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                    <span class="text-gray-400 text-lg">No hay imagen disponible</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Alumnos Inscritos -->
    <div class="mt-8">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Alumnos Inscritos en este Curso</h3>
        @if($curso->alumnos->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alumno</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($curso->alumnos as $alumno)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center">
                                    @if($alumno->imagen)
                                        <img class="h-8 w-8 rounded-full object-cover" src="{{ asset('storage/' . $alumno->imagen) }}" alt="">
                                    @else
                                        <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center">
                                            <span class="text-gray-400 text-xs">Sin img</span>
                                        </div>
                                    @endif
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $alumno->alumno }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $alumno->fecha }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $alumno->estado }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('alumnos.show', $alumno->id) }}" class="text-blue-600 hover:text-blue-900">Ver Detalles</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 text-center py-4">No hay alumnos inscritos en este curso.</p>
        @endif
    </div>
</div>
@endsection