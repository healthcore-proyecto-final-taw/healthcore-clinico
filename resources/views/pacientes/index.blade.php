@extends('layouts.app')

@section('title', 'Pacientes · Health-Core Clínico')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h1 class="h4 mb-1">Búsqueda de Pacientes</h1>
        <p class="text-muted small mb-0">Consulta un paciente por su CURP o registra uno nuevo en el núcleo.</p>
    </div>
    <a href="{{ route('pacientes.create') }}" class="btn btn-primary">
        + Registrar paciente
    </a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <form method="GET" action="{{ route('pacientes.index') }}" class="row g-3 align-items-end">
            <div class="col-md-9">
                <label for="curp" class="form-label">CURP del paciente</label>
                <input
                    type="text"
                    class="form-control text-uppercase"
                    id="curp"
                    name="curp"
                    value="{{ $curp }}"
                    placeholder="Ej. PELJ900101HDFRRL01"
                    maxlength="18"
                    required
                >
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-dark w-100">
                    Buscar por CURP
                </button>
            </div>
        </form>
    </div>
</div>

@if($notFound)
    <div class="alert alert-warning d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            No se encontró ningún paciente registrado con el CURP <code>{{ $curp }}</code>.
        </div>
        <a href="{{ route('pacientes.create', ['curp' => $curp]) }}" class="btn btn-sm btn-warning fw-semibold">
            Registrar con este CURP
        </a>
    </div>
@endif

@if($paciente)
    <div class="card shadow-sm border-0">
        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge bg-success-subtle text-success-emphasis mb-2">Paciente encontrado</span>
                <h2 class="h5 mb-1">{{ $paciente['nombre'] ?? 'Paciente #' . ($paciente['id'] ?? '') }}</h2>
                <p class="text-muted small mb-0">
                    CURP: <code>{{ $paciente['curp'] ?? $curp }}</code>
                    @if(isset($paciente['cobertura']))
                        · Cobertura disponible: <strong>${{ number_format((float) $paciente['cobertura'], 2) }}</strong>
                    @endif
                </p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('pacientes.show', $paciente['id']) }}" class="btn btn-primary">
                    Ver expediente
                </a>
                <a href="{{ route('expedientes.create', $paciente['id']) }}" class="btn btn-outline-primary">
                    Nueva consulta
                </a>
            </div>
        </div>
    </div>
@endif
@endsection
