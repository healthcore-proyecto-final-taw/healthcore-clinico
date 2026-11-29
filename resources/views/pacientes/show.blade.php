@extends('layouts.app')

@section('title', 'Expediente del Paciente · Health-Core Clínico')

@section('content')
<div class="mb-3">
    <a href="{{ route('pacientes.index') }}" class="btn btn-outline-secondary btn-sm">
        &larr; Volver a búsqueda
    </a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="text-muted small text-uppercase">Paciente #{{ $paciente['id'] }}</span>
            <h1 class="h4 mb-1">{{ $paciente['nombre'] ?? 'Paciente #' . $paciente['id'] }}</h1>
            <p class="text-muted small mb-0">
                @if(!empty($paciente['curp']))
                    CURP: <code>{{ $paciente['curp'] }}</code>
                @endif
                @if(isset($paciente['cobertura']))
                    · Cobertura: <strong>${{ number_format((float) $paciente['cobertura'], 2) }}</strong>
                @endif
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('expedientes.create', $paciente['id']) }}" class="btn btn-primary">
                + Nueva consulta
            </a>
            <a href="{{ route('recetas.create', $paciente['id']) }}" class="btn btn-outline-primary">
                + Emitir receta
            </a>
            <a href="{{ route('recargas.create', $paciente['id']) }}" class="btn btn-outline-success">
                + Recargar cobertura
            </a>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h2 class="h6 mb-0">Historial de Consultas y Expedientes</h2>
    </div>
    <div class="card-body p-0">
        @if(count($expedientes) === 0)
            <div class="p-4 text-center text-muted">
                Este paciente aún no tiene consultas registradas.
            </div>
        @else
            <div class="list-group list-group-flush">
                @foreach($expedientes as $exp)
                    <div class="list-group-item p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="h6 mb-0">
                                {{ $exp['diagnostico'] ?? 'Consulta médica' }}
                            </h3>
                            <small class="text-muted">
                                {{ isset($exp['created_at']) ? \Carbon\Carbon::parse($exp['created_at'])->format('d/m/Y H:i') : 'Registro #' . ($exp['id'] ?? '') }}
                            </small>
                        </div>
                        <p class="mb-1 small">
                            <strong>Motivo:</strong> {{ $exp['motivo'] ?? '—' }}
                        </p>
                        @if(!empty($exp['notas']))
                            <p class="mb-2 small text-muted">
                                <strong>Notas:</strong> {{ $exp['notas'] }}
                            </p>
                        @endif
                        <div>
                            <a href="{{ route('recetas.create', ['id' => $paciente['id'], 'expediente_id' => $exp['id'] ?? null]) }}" class="btn btn-sm btn-outline-primary">
                                Emitir receta para esta consulta
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
