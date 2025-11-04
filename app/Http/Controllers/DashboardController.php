<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\Alumno;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCursos = Curso::count();
        $totalAlumnos = Alumno::count();
        $cursosActivos = Curso::where('activo', true)->count();
        $ultimosAlumnos = Alumno::with('curso')->latest()->take(5)->get();

        return view('dashboard', compact('totalCursos', 'totalAlumnos', 'cursosActivos', 'ultimosAlumnos'));
    }
}