<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Inscripciones</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="{{ route('dashboard') }}" class="text-xl font-bold">Sistema de Inscripciones</a>
                <div class="flex space-x-4">
                    <a href="{{ route('dashboard') }}" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">Dashboard</a>
                    <a href="{{ route('cursos.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">Cursos</a>
                    <a href="{{ route('alumnos.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded transition duration-200">Alumnos</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <main class="container mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>