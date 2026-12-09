@extends('layouts.app')
@section('titulo', 'Control de Pacientes')

@section('contenido')
@if($medicos->isEmpty())
    <div class="alert alert-info shadow-sm border-0">
        Aún no hay médicos registrados. <a href="{{ route('medicos.index') }}" class="alert-link">Registra primero las especialidades y médicos</a> para poder asignar pacientes.
    </div>
@endif

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0 text-primary"><i class="bi bi-person-plus-fill me-1"></i> Nuevo Ingreso de Paciente</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('pacientes.guardar') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-5">
                    <label for="nombre" class="form-label">Nombre completo</label>
                    <input type="text"
                           class="form-control @error('nombre') is-invalid @enderror"
                           id="nombre"
                           name="nombre"
                           value="{{ old('nombre') }}"
                           required>
                    @error('nombre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-2">
                    <label for="edad" class="form-label">Edad</label>
                    <input type="number"
                           class="form-control @error('edad') is-invalid @enderror"
                           id="edad"
                           name="edad"
                           min="0"
                           max="130"
                           value="{{ old('edad') }}"
                           required>
                    @error('edad')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-2">
                    <label for="sexo" class="form-label">Sexo</label>
                    <select class="form-select @error('sexo') is-invalid @enderror" id="sexo" name="sexo" required>
                        <option value="" selected disabled>Seleccionar...</option>
                        <option value="Masculino" {{ old('sexo') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                        <option value="Femenino" {{ old('sexo') == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                        <option value="Otro" {{ old('sexo') == 'Otro' ? 'selected' : '' }}>Otro</option>
                    </select>
                    @error('sexo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="telefono" class="form-label">Teléfono de contacto</label>
                    <input type="text"
                           class="form-control @error('telefono') is-invalid @enderror"
                           id="telefono"
                           name="telefono"
                           value="{{ old('telefono') }}"
                           required>
                    @error('telefono')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-5">
                    <label for="medico_id" class="form-label">Médico Tratante (Especialidad)</label>
                    <select class="form-select @error('medico_id') is-invalid @enderror"
                            id="medico_id"
                            name="medico_id"
                            required>
                        <option value="" selected disabled>Seleccionar médico...</option>
                        @foreach($medicos as $medico)
                            <option value="{{ $medico->id }}" {{ old('medico_id') == $medico->id ? 'selected' : '' }}>
                                {{ $medico->nombre }} — ({{ $medico->especialidad->nombre ?? 'General' }})
                            </option>
                        @endforeach
                    </select>
                    @error('medico_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-7">
                    <label for="diagnostico" class="form-label">Motivo de consulta / Diagnóstico</label>
                    <input type="text"
                           class="form-control @error('diagnostico') is-invalid @enderror"
                           id="diagnostico"
                           name="diagnostico"
                           value="{{ old('diagnostico') }}"
                           required>
                    @error('diagnostico')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-primary px-4" {{ $medicos->isEmpty() ? 'disabled' : '' }}>
                    Registrar Paciente
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Barra de filtro multicriterio -->
<div class="card shadow-sm border-0 mb-3">
    <div class="card-body py-2">
        <form action="{{ route('pacientes.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text"
                       name="buscar"
                       class="form-control"
                       placeholder="Buscar por nombre o diagnóstico..."
                       value="{{ $buscar ?? '' }}">
            </div>
            <div class="col-md-3">
                <select name="especialidad_id" class="form-select">
                    <option value="">Todas las especialidades</option>
                    @foreach($especialidades as $esp)
                        <option value="{{ $esp->id }}" {{ ($especialidadId ?? '') == $esp->id ? 'selected' : '' }}>
                            {{ $esp->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="medico_id" class="form-select">
                    <option value="">Todos los médicos</option>
                    @foreach($medicos as $medico)
                        <option value="{{ $medico->id }}" {{ ($medicoId ?? '') == $medico->id ? 'selected' : '' }}>
                            {{ $medico->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-dark flex-grow-1">
                    <i class="bi bi-funnel"></i> Filtrar
                </button>
                @if(!empty($buscar) || !empty($medicoId) || !empty($especialidadId))
                    <a href="{{ route('pacientes.index') }}" class="btn btn-outline-secondary" title="Limpiar filtros">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Tabla de pacientes -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Expedientes de Pacientes</h5>
        <span class="badge bg-light text-dark">Total: {{ $pacientes->count() }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-secondary">
                    <tr>
                        <th>Expediente</th>
                        <th>Paciente</th>
                        <th>Edad / Sexo</th>
                        <th>Teléfono</th>
                        <th>Médico / Especialidad</th>
                        <th>Diagnóstico</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pacientes as $paciente)
                    <tr>
                        <td><strong>#{{ str_pad($paciente->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
                        <td class="fw-semibold">{{ $paciente->nombre }}</td>
                        <td>{{ $paciente->edad }} años <small class="text-muted">({{ $paciente->sexo }})</small></td>
                        <td>{{ $paciente->telefono }}</td>
                        <td>
                            @if($paciente->medico)
                                <div>{{ $paciente->medico->nombre }}</div>
                                <span class="badge bg-info text-dark">
                                    {{ $paciente->medico->especialidad->nombre ?? 'Sin área' }}
                                </span>
                            @else
                                <span class="badge bg-secondary">Sin médico asignado</span>
                            @endif
                        </td>
                        <td>{{ $paciente->diagnostico }}</td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('pacientes.editar', $paciente->id) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('pacientes.eliminar', $paciente->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('¿Eliminar el expediente de {{ $paciente->nombre }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No se encontraron pacientes registrados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection