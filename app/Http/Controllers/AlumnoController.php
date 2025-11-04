<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Curso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlumnoController extends Controller
{
    public function index()
    {
        $alumnos = Alumno::with('curso')->get();
        return view('alumnos.index', compact('alumnos'));
    }

    public function create()
    {
        $cursos = Curso::where('activo', true)->get();
        return view('alumnos.create', compact('cursos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alumno' => 'required|string|max:255',
            'curso_id' => 'required|exists:cursos,curso_id',
            'fecha' => 'required|date',
            'estado' => 'required|string|max:50',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $alumno = new Alumno();
        $alumno->alumno = $request->alumno;
        $alumno->curso_id = $request->curso_id;
        $alumno->fecha = $request->fecha;
        $alumno->estado = $request->estado;

        if ($request->hasFile('imagen')) {
            $imagenPath = $request->file('imagen')->store('alumnos', 'public');
            $alumno->imagen = $imagenPath;
        }

        $alumno->save();

        return redirect()->route('alumnos.index')->with('success', 'Alumno inscrito exitosamente.');
    }

    public function show($id)
    {
        $alumno = Alumno::with('curso')->findOrFail($id);
        return view('alumnos.show', compact('alumno'));
    }

    public function edit($id)
    {
        $alumno = Alumno::findOrFail($id);
        $cursos = Curso::where('activo', true)->get();
        return view('alumnos.edit', compact('alumno', 'cursos'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'alumno' => 'required|string|max:255',
            'curso_id' => 'required|exists:cursos,curso_id',
            'fecha' => 'required|date',
            'estado' => 'required|string|max:50',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $alumno = Alumno::findOrFail($id);
        $alumno->alumno = $request->alumno;
        $alumno->curso_id = $request->curso_id;
        $alumno->fecha = $request->fecha;
        $alumno->estado = $request->estado;

        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior si existe
            if ($alumno->imagen) {
                Storage::disk('public')->delete($alumno->imagen);
            }
            $imagenPath = $request->file('imagen')->store('alumnos', 'public');
            $alumno->imagen = $imagenPath;
        }

        $alumno->save();

        return redirect()->route('alumnos.index')->with('success', 'Alumno actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $alumno = Alumno::findOrFail($id);
        if ($alumno->imagen) {
            Storage::disk('public')->delete($alumno->imagen);
        }
        $alumno->delete();

        return redirect()->route('alumnos.index')->with('success', 'Alumno eliminado exitosamente.');
    }
}