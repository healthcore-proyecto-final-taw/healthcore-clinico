@extends('layouts.app')

@section('title', 'Registrar Paciente · Health-Core Clínico')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 mb-0">Registrar Nuevo Paciente</h1>
            <a href="{{ route('pacientes.index') }}" class="btn btn-outline-secondary btn-sm">Volver</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('pacientes.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre completo</label>
                        <input
                            type="text"
                            class="form-control @error('nombre') is-invalid @enderror"
                            id="nombre"
                            name="nombre"
                            value="{{ old('nombre') }}"
                            placeholder="Ej. Juan Carlos Pérez López"
                            required
                            autofocus
                        >
                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="curp" class="form-label">CURP</label>
                        <input
                            type="text"
                            class="form-control text-uppercase @error('curp') is-invalid @enderror"
                            id="curp"
                            name="curp"
                            value="{{ old('curp', $curpInicial) }}"
                            placeholder="18 caracteres"
                            maxlength="18"
                            required
                        >
                        @error('curp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
                        <input
                            type="date"
                            class="form-control @error('fecha_nacimiento') is-invalid @enderror"
                            id="fecha_nacimiento"
                            name="fecha_nacimiento"
                            value="{{ old('fecha_nacimiento') }}"
                        >
                        @error('fecha_nacimiento')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="cobertura" class="form-label">Cobertura inicial (MXN, opcional)</label>
                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            class="form-control @error('cobertura') is-invalid @enderror"
                            id="cobertura"
                            name="cobertura"
                            value="{{ old('cobertura', '0.00') }}"
                        >
                        @error('cobertura')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('pacientes.index') }}" class="btn btn-light">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar paciente</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
