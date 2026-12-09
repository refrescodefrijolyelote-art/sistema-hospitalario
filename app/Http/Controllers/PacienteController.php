<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Models\Medico;
use App\Models\Especialidad;
use Illuminate\Http\Request;
use Exception;

class PacienteController extends Controller
{
    public function index(Request $request)
    {
        try {
            $buscar = $request->input('buscar');
            $medicoId = $request->input('medico_id');
            $especialidadId = $request->input('especialidad_id');

            $pacientes = Paciente::with('medico.especialidad')
                ->when($buscar, function ($query, $buscar) {
                    $query->where(function ($q) use ($buscar) {
                        $q->where('nombre', 'like', "%{$buscar}%")
                          ->orWhere('diagnostico', 'like', "%{$buscar}%");
                    });
                })
                ->when($medicoId, function ($query, $medicoId) {
                    $query->where('medico_id', $medicoId);
                })
                ->when($especialidadId, function ($query, $especialidadId) {
                    $query->whereHas('medico', function ($q) use ($especialidadId) {
                        $q->where('especialidad_id', $especialidadId);
                    });
                })
                ->orderBy('id', 'desc')
                ->get();

            $medicos = Medico::with('especialidad')->orderBy('nombre', 'asc')->get();
            $especialidades = Especialidad::orderBy('nombre', 'asc')->get();

            return view('pacientes.index', compact(
                'pacientes',
                'medicos',
                'especialidades',
                'buscar',
                'medicoId',
                'especialidadId'
            ));
        } catch (Exception $e) {
            return view('pacientes.index', [
                'pacientes' => collect(),
                'medicos' => collect(),
                'especialidades' => collect(),
                'buscar' => '',
                'medicoId' => '',
                'especialidadId' => ''
            ])->with('error', 'No se pudo conectar con la base de datos para cargar los pacientes.');
        }
    }

    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'nombre'      => 'required|string|max:120',
            'edad'        => 'required|integer|min:0|max:130',
            'sexo'        => 'required|in:Masculino,Femenino,Otro',
            'telefono'    => 'required|digits_between:7,15',
            'medico_id'   => 'required|exists:medicos,id',
            'diagnostico' => 'required|string|min:4',
        ], [
            'nombre.required'         => 'El nombre del paciente es obligatorio.',
            'edad.required'           => 'La edad es obligatoria.',
            'edad.min'                => 'La edad no puede ser negativa.',
            'edad.max'                => 'La edad máxima permitida es 130 años.',
            'sexo.required'           => 'Selecciona el sexo del paciente.',
            'telefono.required'       => 'El teléfono es obligatorio.',
            'telefono.digits_between' => 'El teléfono debe tener entre 7 y 15 dígitos.',
            'medico_id.required'      => 'Debes asignar un médico tratante.',
            'medico_id.exists'        => 'El médico seleccionado no es válido.',
            'diagnostico.required'    => 'El motivo de consulta o diagnóstico es obligatorio.',
            'diagnostico.min'         => 'Describe brevemente el diagnóstico (mínimo 4 caracteres).',
        ]);

        try {
            Paciente::create($datos);
            return redirect()->route('pacientes.index')
                ->with('success', 'Paciente registrado correctamente en el sistema.');
        } catch (Exception $e) {
            return back()->withInput()
                ->with('error', 'Error de base de datos al guardar el paciente.');
        }
    }

    public function editar($id)
    {
        $paciente = Paciente::find($id);

        if (!$paciente) {
            return redirect()->route('pacientes.index')
                ->with('error', 'El expediente solicitado no existe o ya fue eliminado.');
        }

        $medicos = Medico::with('especialidad')->orderBy('nombre', 'asc')->get();
        return view('pacientes.editar', compact('paciente', 'medicos'));
    }

    public function actualizar(Request $request, $id)
    {
        $paciente = Paciente::find($id);

        if (!$paciente) {
            return redirect()->route('pacientes.index')
                ->with('error', 'No se encontró el expediente que intentas actualizar.');
        }

        $datos = $request->validate([
            'nombre'      => 'required|string|max:120',
            'edad'        => 'required|integer|min:0|max:130',
            'sexo'        => 'required|in:Masculino,Femenino,Otro',
            'telefono'    => 'required|digits_between:7,15',
            'medico_id'   => 'required|exists:medicos,id',
            'diagnostico' => 'required|string|min:4',
        ]);

        try {
            $paciente->update($datos);
            return redirect()->route('pacientes.index')
                ->with('success', 'Expediente #' . str_pad($paciente->id, 4, '0', STR_PAD_LEFT) . ' actualizado.');
        } catch (Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al actualizar el expediente del paciente.');
        }
    }

    public function eliminar($id)
    {
        $paciente = Paciente::find($id);

        if (!$paciente) {
            return redirect()->route('pacientes.index')
                ->with('error', 'El expediente que intentas eliminar no existe.');
        }

        try {
            $nombre = $paciente->nombre;
            $paciente->delete();
            return redirect()->route('pacientes.index')
                ->with('success', "El expediente de {$nombre} fue eliminado del sistema.");
        } catch (Exception $e) {
            return redirect()->route('pacientes.index')
                ->with('error', 'Error al eliminar el expediente de la base de datos.');
        }
    }
}