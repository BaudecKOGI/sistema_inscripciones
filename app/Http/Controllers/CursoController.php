<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CursoController extends Controller
{
    public function index()
    {
        $cursos = Curso::all();
        return view('cursos.index', compact('cursos'));
    }

    public function create()
    {
        return view('cursos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'creditos' => 'required|integer',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $curso = new Curso();
        $curso->nombre = $request->nombre;
        $curso->creditos = $request->creditos;
        $curso->activo = $request->has('activo');

        if ($request->hasFile('imagen')) {
            $imagenPath = $request->file('imagen')->store('cursos', 'public');
            $curso->imagen = $imagenPath;
        }

        $curso->save();

        return redirect()->route('cursos.index')->with('success', 'Curso creado exitosamente.');
    }

    public function show($id)
    {
        $curso = Curso::with('alumnos')->findOrFail($id);
        return view('cursos.show', compact('curso'));
    }

    public function edit($id)
    {
        $curso = Curso::findOrFail($id);
        return view('cursos.edit', compact('curso'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'creditos' => 'required|integer',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $curso = Curso::findOrFail($id);
        $curso->nombre = $request->nombre;
        $curso->creditos = $request->creditos;
        $curso->activo = $request->has('activo');

        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior si existe
            if ($curso->imagen) {
                Storage::disk('public')->delete($curso->imagen);
            }
            $imagenPath = $request->file('imagen')->store('cursos', 'public');
            $curso->imagen = $imagenPath;
        }

        $curso->save();

        return redirect()->route('cursos.index')->with('success', 'Curso actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $curso = Curso::findOrFail($id);
        if ($curso->imagen) {
            Storage::disk('public')->delete($curso->imagen);
        }
        $curso->delete();

        return redirect()->route('cursos.index')->with('success', 'Curso eliminado exitosamente.');
    }
}