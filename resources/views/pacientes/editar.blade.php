@extends('layouts.app')
@section('titulo', 'Editar Expediente')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Actualizar Expediente #{{ str_pad($paciente->id, 4, '0', STR_PAD_LEFT) }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('pacientes.actualizar', $paciente->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nombre" class="form-label">Nombre completo</label>
                            <input type="text"
                                   class="form-control @error('nombre') is-invalid @enderror"
                                   id="nombre"
                                   name="nombre"
                                   value="{{ old('nombre', $paciente->nombre) }}"
                                   required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="edad" class="form-label">Edad</label>
                            <input type="number"
                                   class="form-control @error('edad') is-invalid @enderror"
                                   id="edad"
                                   name="edad"
                                   min="0"
                                   max="130"
                                   value="{{ old('edad', $paciente->edad) }}"
                                   required>
                            @error('edad')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="sexo" class="form-label">Sexo</label>
                            <select class="form-select @error('sexo') is-invalid @enderror" id="sexo" name="sexo" required>
                                <option value="Masculino" {{ old('sexo', $paciente->sexo) == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                                <option value="Femenino" {{ old('sexo', $paciente->sexo) == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                                <option value="Otro" {{ old('sexo', $paciente->sexo) == 'Otro' ? 'selected' : '' }}>Otro</option>
                            </select>
                            @error('sexo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-5">
                            <label for="telefono" class="form-label">Teléfono de contacto</label>
                            <input type="text"
                                   class="form-control @error('telefono') is-invalid @enderror"
                                   id="telefono"
                                   name="telefono"
                                   value="{{ old('telefono', $paciente->telefono) }}"
                                   required>
                            @error('telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-7">
                            <label for="medico_id" class="form-label">Médico Tratante</label>
                            <select class="form-select @error('medico_id') is-invalid @enderror"
                                    id="medico_id"
                                    name="medico_id"
                                    required>
                                @foreach($medicos as $medico)
                                    <option value="{{ $medico->id }}" {{ old('medico_id', $paciente->medico_id) == $medico->id ? 'selected' : '' }}>
                                        {{ $medico->nombre }} — ({{ $medico->especialidad->nombre ?? 'General' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('medico_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="diagnostico" class="form-label">Diagnóstico</label>
                            <textarea class="form-control @error('diagnostico') is-invalid @enderror"
                                      id="diagnostico"
                                      name="diagnostico"
                                      rows="3"
                                      required>{{ old('diagnostico', $paciente->diagnostico) }}</textarea>
                            @error('diagnostico')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('pacientes.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success px-4">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection