@extends('layouts.app')
@section('titulo', 'Directorio de Médicos')

@section('contenido')
@if($especialidades->isEmpty())
    <div class="alert alert-info shadow-sm border-0">
        No hay especialidades registradas. <a href="{{ route('especialidades.index') }}" class="alert-link">Registra al menos una especialidad aquí</a> antes de dar de alta médicos.
    </div>
@endif

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0 text-primary"><i class="bi bi-person-badge me-1"></i> Registrar Nuevo Médico</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('medicos.guardar') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="nombre" class="form-label">Nombre del médico</label>
                    <input type="text"
                           class="form-control @error('nombre') is-invalid @enderror"
                           id="nombre"
                           name="nombre"
                           placeholder="Ej. Dra. Sofía Ramírez"
                           value="{{ old('nombre') }}"
                           required>
                    @error('nombre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-2">
                    <label for="cedula" class="form-label">Cédula Prof.</label>
                    <input type="text"
                           class="form-control @error('cedula') is-invalid @enderror"
                           id="cedula"
                           name="cedula"
                           value="{{ old('cedula') }}"
                           required>
                    @error('cedula')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="telefono" class="form-label">Teléfono</label>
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

                <div class="col-md-3">
                    <label for="especialidad_id" class="form-label">Especialidad</label>
                    <select class="form-select @error('especialidad_id') is-invalid @enderror"
                            id="especialidad_id"
                            name="especialidad_id"
                            required>
                        <option value="" selected disabled>Seleccionar...</option>
                        @foreach($especialidades as $esp)
                            <option value="{{ $esp->id }}" {{ old('especialidad_id') == $esp->id ? 'selected' : '' }}>
                                {{ $esp->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('especialidad_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-primary px-4" {{ $especialidades->isEmpty() ? 'disabled' : '' }}>
                    Guardar Médico
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Barra de filtro -->
<div class="card shadow-sm border-0 mb-3">
    <div class="card-body py-2">
        <form action="{{ route('medicos.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text"
                       name="buscar"
                       class="form-control"
                       placeholder="Filtrar por nombre o cédula..."
                       value="{{ $buscar ?? '' }}">
            </div>
            <div class="col-md-4">
                <select name="especialidad_id" class="form-select">
                    <option value="">Todas las especialidades</option>
                    @foreach($especialidades as $esp)
                        <option value="{{ $esp->id }}" {{ ($especialidadId ?? '') == $esp->id ? 'selected' : '' }}>
                            {{ $esp->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-grow-1">
                    <i class="bi bi-funnel me-1"></i> Filtrar
                </button>
                @if(!empty($buscar) || !empty($especialidadId))
                    <a href="{{ route('medicos.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Tabla -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Médicos Registrados</h5>
        <span class="badge bg-light text-dark">Total: {{ $medicos->count() }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-secondary">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Cédula</th>
                        <th>Teléfono</th>
                        <th>Especialidad</th>
                        <th class="text-center">Pacientes</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($medicos as $medico)
                    <tr>
                        <td>{{ $medico->id }}</td>
                        <td class="fw-semibold">{{ $medico->nombre }}</td>
                        <td><code>{{ $medico->cedula }}</code></td>
                        <td>{{ $medico->telefono }}</td>
                        <td>
                            <span class="badge bg-info text-dark">
                                {{ $medico->especialidad->nombre ?? 'Sin especialidad' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-secondary">{{ $medico->pacientes_count }}</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('medicos.editar', $medico->id) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('medicos.eliminar', $medico->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('¿Eliminar al médico {{ $medico->nombre }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No se encontraron médicos con los criterios indicados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection