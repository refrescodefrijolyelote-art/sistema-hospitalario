<?php

namespace App\Http\Controllers;

use App\Models\Especialidad;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Exception;

class EspecialidadController extends Controller
{
    public function index(Request $request)
    {
        try {
            $buscar = $request->input('buscar');

            $especialidades = Especialidad::withCount('medicos')
                ->when($buscar, function ($query, $buscar) {
                    $query->where('nombre', 'like', "%{$buscar}%")
                          ->orWhere('descripcion', 'like', "%{$buscar}%");
                })
                ->orderBy('nombre', 'asc')
                ->get();

            return view('especialidades.index', compact('especialidades', 'buscar'));
        } catch (Exception $e) {
            return view('especialidades.index', ['especialidades' => collect(), 'buscar' => ''])
                ->with('error', 'Error al cargar las especialidades desde la base de datos.');
        }
    }

    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'nombre'      => 'required|string|max:100|unique:especialidades,nombre',
            'descripcion' => 'nullable|string|max:255',
        ], [
            'nombre.required' => 'El nombre de la especialidad es obligatorio.',
            'nombre.unique'   => 'Esta especialidad ya está registrada.',
            'nombre.max'      => 'El nombre no puede exceder los 100 caracteres.',
        ]);

        try {
            Especialidad::create($datos);
            return redirect()->route('especialidades.index')
                ->with('success', 'Especialidad registrada correctamente.');
        } catch (Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al guardar la especialidad.');
        }
    }

    public function editar($id)
    {
        $especialidad = Especialidad::find($id);

        if (!$especialidad) {
            return redirect()->route('especialidades.index')
                ->with('error', 'La especialidad solicitada no existe.');
        }

        return view('especialidades.editar', compact('especialidad'));
    }

    public function actualizar(Request $request, $id)
    {
        $especialidad = Especialidad::find($id);

        if (!$especialidad) {
            return redirect()->route('especialidades.index')
                ->with('error', 'No se encontró la especialidad para actualizar.');
        }

        $datos = $request->validate([
            'nombre'      => 'required|string|max:100|unique:especialidades,nombre,' . $especialidad->id,
            'descripcion' => 'nullable|string|max:255',
        ], [
            'nombre.required' => 'El nombre de la especialidad es obligatorio.',
            'nombre.unique'   => 'Ya existe otra especialidad con ese nombre.',
        ]);

        try {
            $especialidad->update($datos);
            return redirect()->route('especialidades.index')
                ->with('success', 'Especialidad actualizada correctamente.');
        } catch (Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al actualizar la especialidad.');
        }
    }

    public function eliminar($id)
    {
        $especialidad = Especialidad::find($id);

        if (!$especialidad) {
            return redirect()->route('especialidades.index')
                ->with('error', 'La especialidad que intentas eliminar no existe.');
        }

        try {
            $nombre = $especialidad->nombre;
            $especialidad->delete();
            return redirect()->route('especialidades.index')
                ->with('success', "La especialidad '{$nombre}' fue eliminada.");
        } catch (QueryException $e) {
            if ($e->getCode() == '23000') {
                return redirect()->route('especialidades.index')
                    ->with('error', 'No se puede eliminar esta especialidad porque tiene médicos asignados.');
            }
            return redirect()->route('especialidades.index')
                ->with('error', 'Error de base de datos al eliminar la especialidad.');
        }
    }
}