@extends('layouts.app')
@section('titulo', 'Especialidades Médicas')

@section('contenido')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0 text-primary"><i class="bi bi-plus-circle me-1"></i> Nueva Especialidad Médica</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('especialidades.guardar') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="nombre" class="form-label">Nombre de la especialidad</label>
                    <input type="text"
                           class="form-control @error('nombre') is-invalid @enderror"
                           id="nombre"
                           name="nombre"
                           placeholder="Ej. Cardiología"
                           value="{{ old('nombre') }}"
                           required>
                    @error('nombre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="descripcion" class="form-label">Descripción (opcional)</label>
                    <input type="text"
                           class="form-control @error('descripcion') is-invalid @enderror"
                           id="descripcion"
                           name="descripcion"
                           placeholder="Ej. Atención de enfermedades cardiovasculares"
                           value="{{ old('descripcion') }}">
                    @error('descripcion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Guardar</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Barra de filtro -->
<div class="card shadow-sm border-0 mb-3">
    <div class="card-body py-2">
        <form action="{{ route('especialidades.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-8">
                <input type="text"
                       name="buscar"
                       class="form-control"
                       placeholder="Filtrar especialidades por nombre o descripción..."
                       value="{{ $buscar ?? '' }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-grow-1">
                    <i class="bi bi-search me-1"></i> Filtrar
                </button>
                @if(!empty($buscar))
                    <a href="{{ route('especialidades.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Tabla -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Catálogo de Especialidades</h5>
        <span class="badge bg-light text-dark">Total: {{ $especialidades->count() }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-secondary">
                    <tr>
                        <th>ID</th>
                        <th>Especialidad</th>
                        <th>Descripción</th>
                        <th class="text-center">Médicos Adscritos</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($especialidades as $esp)
                    <tr>
                        <td>{{ $esp->id }}</td>
                        <td class="fw-semibold">{{ $esp->nombre }}</td>
                        <td>{{ $esp->descripcion ?? 'Sin descripción' }}</td>
                        <td class="text-center">
                            <span class="badge bg-primary">{{ $esp->medicos_count }}</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('especialidades.editar', $esp->id) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('especialidades.eliminar', $esp->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('¿Eliminar la especialidad {{ $esp->nombre }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No se encontraron especialidades.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection