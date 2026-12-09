<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use App\Models\Especialidad;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Exception;

class MedicoController extends Controller
{
    public function index(Request $request)
    {
        try {
            $buscar = $request->input('buscar');
            $especialidadId = $request->input('especialidad_id');

            $medicos = Medico::with('especialidad')
                ->withCount('pacientes')
                ->when($buscar, function ($query, $buscar) {
                    $query->where(function ($q) use ($buscar) {
                        $q->where('nombre', 'like', "%{$buscar}%")
                          ->orWhere('cedula', 'like', "%{$buscar}%");
                    });
                })
                ->when($especialidadId, function ($query, $especialidadId) {
                    $query->where('especialidad_id', $especialidadId);
                })
                ->orderBy('nombre', 'asc')
                ->get();

            $especialidades = Especialidad::orderBy('nombre', 'asc')->get();

            return view('medicos.index', compact('medicos', 'especialidades', 'buscar', 'especialidadId'));
        } catch (Exception $e) {
            return view('medicos.index', [
                'medico' => collect(),
                'especialidades' => collect(),
                'buscar' => '',
                'especialidadId' => ''
            ])->with('error', 'Error al cargar los médicos desde la base de datos.');
        }
    }

    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'nombre'          => 'required|string|max:120',
            'cedula'          => 'required|string|max:30|unique:medicos,cedula',
            'telefono'        => 'required|digits_between:7,15',
            'especialidad_id' => 'required|exists:especialidades,id',
        ], [
            'nombre.required'          => 'El nombre del médico es obligatorio.',
            'cedula.required'          => 'La cédula profesional es obligatoria.',
            'cedula.unique'            => 'Esta cédula profesional ya está registrada.',
            'telefono.required'        => 'El teléfono es obligatorio.',
            'telefono.digits_between'  => 'El teléfono debe tener entre 7 y 15 dígitos.',
            'especialidad_id.required' => 'Selecciona una especialidad médica.',
            'especialidad_id.exists'   => 'La especialidad seleccionada no es válida.',
        ]);

        try {
            Medico::create($datos);
            return redirect()->route('medicos.index')
                ->with('success', 'Médico registrado correctamente.');
        } catch (Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al guardar el registro del médico.');
        }
    }

    public function editar($id)
    {
        $medico = Medico::find($id);

        if (!$medico) {
            return redirect()->route('medicos.index')
                ->with('error', 'El médico solicitado no existe.');
        }

        $especialidades = Especialidad::orderBy('nombre', 'asc')->get();
        return view('medicos.editar', compact('medico', 'especialidades'));
    }

    public function actualizar(Request $request, $id)
    {
        $medico = Medico::find($id);

        if (!$medico) {
            return redirect()->route('medicos.index')
                ->with('error', 'No se encontró el médico para actualizar.');
        }

        $datos = $request->validate([
            'nombre'          => 'required|string|max:120',
            'cedula'          => 'required|string|max:30|unique:medicos,cedula,' . $medico->id,
            'telefono'        => 'required|digits_between:7,15',
            'especialidad_id' => 'required|exists:especialidades,id',
        ], [
            'nombre.required'          => 'El nombre del médico es obligatorio.',
            'cedula.required'          => 'La cédula profesional es obligatoria.',
            'cedula.unique'            => 'Esa cédula pertenece a otro médico.',
            'telefono.digits_between'  => 'El teléfono debe tener entre 7 y 15 dígitos.',
            'especialidad_id.required' => 'Selecciona una especialidad médica.',
        ]);

        try {
            $medico->update($datos);
            return redirect()->route('medicos.index')
                ->with('success', 'Datos del médico actualizados correctamente.');
        } catch (Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al actualizar los datos del médico.');
        }
    }

    public function eliminar($id)
    {
        $medico = Medico::find($id);

        if (!$medico) {
            return redirect()->route('medicos.index')
                ->with('error', 'El médico que intentas eliminar no existe.');
        }

        try {
            $nombre = $medico->nombre;
            $medico->delete();
            return redirect()->route('medicos.index')
                ->with('success', "El registro de {$nombre} fue eliminado.");
        } catch (QueryException $e) {
            if ($e->getCode() == '23000') {
                return redirect()->route('medicos.index')
                    ->with('error', 'No se puede eliminar este médico porque tiene pacientes asignados.');
            }
            return redirect()->route('medicos.index')
                ->with('error', 'Error al eliminar el médico de la base de datos.');
        }
    }
}