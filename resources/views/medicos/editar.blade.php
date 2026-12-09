@extends('layouts.app')
@section('titulo', 'Editar Médico')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Editar Médico #{{ $medico->id }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('medicos.actualizar', $medico->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nombre" class="form-label">Nombre del médico</label>
                            <input type="text"
                                   class="form-control @error('nombre') is-invalid @enderror"
                                   id="nombre"
                                   name="nombre"
                                   value="{{ old('nombre', $medico->nombre) }}"
                                   required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="cedula" class="form-label">Cédula profesional</label>
                            <input type="text"
                                   class="form-control @error('cedula') is-invalid @enderror"
                                   id="cedula"
                                   name="cedula"
                                   value="{{ old('cedula', $medico->cedula) }}"
                                   required>
                            @error('cedula')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text"
                                   class="form-control @error('telefono') is-invalid @enderror"
                                   id="telefono"
                                   name="telefono"
                                   value="{{ old('telefono', $medico->telefono) }}"
                                   required>
                            @error('telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="especialidad_id" class="form-label">Especialidad</label>
                            <select class="form-select @error('especialidad_id') is-invalid @enderror"
                                    id="especialidad_id"
                                    name="especialidad_id"
                                    required>
                                @foreach($especialidades as $esp)
                                    <option value="{{ $esp->id }}" {{ old('especialidad_id', $medico->especialidad_id) == $esp->id ? 'selected' : '' }}>
                                        {{ $esp->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('especialidad_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('medicos.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection