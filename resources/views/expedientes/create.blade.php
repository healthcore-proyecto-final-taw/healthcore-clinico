@extends('layouts.app')

@section('title', 'Nueva Consulta · Health-Core Clínico')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="h4 mb-0">Nueva Consulta Médica</h1>
                <p class="text-muted small mb-0">
                    Paciente: <strong>{{ $paciente['nombre'] ?? 'Paciente #' . $paciente['id'] }}</strong>
                    @if(!empty($paciente['curp']))
                        (<code>{{ $paciente['curp'] }}</code>)
                    @endif
                </p>
            </div>
            <a href="{{ route('pacientes.show', $paciente['id']) }}" class="btn btn-outline-secondary btn-sm">Volver</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('expedientes.store', $paciente['id']) }}">
                    @csrf

                    <div class="mb-3">
                        <label for="motivo" class="form-label">Motivo de consulta</label>
                        <input
                            type="text"
                            class="form-control @error('motivo') is-invalid @enderror"
                            id="motivo"
                            name="motivo"
                            value="{{ old('motivo') }}"
                            placeholder="Ej. Dolor de garganta y fiebre de 2 días"
                            required
                            autofocus
                        >
                        @error('motivo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="diagnostico" class="form-label">Diagnóstico</label>
                        <input
                            type="text"
                            class="form-control @error('diagnostico') is-invalid @enderror"
                            id="diagnostico"
                            name="diagnostico"
                            value="{{ old('diagnostico') }}"
                            placeholder="Ej. Faringitis aguda"
                            required
                        >
                        @error('diagnostico')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="notas" class="form-label">Notas clínicas e indicaciones</label>
                        <textarea
                            class="form-control @error('notas') is-invalid @enderror"
                            id="notas"
                            name="notas"
                            rows="4"
                            placeholder="Observaciones, signos vitales, indicaciones..."
                        >{{ old('notas') }}</textarea>
                        @error('notas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('pacientes.show', $paciente['id']) }}" class="btn btn-light">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar consulta</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
