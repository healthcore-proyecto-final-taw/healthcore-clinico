@extends('layouts.app')

@section('title', 'Receta Emitida · Health-Core Clínico')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4 text-center">
                <span class="badge bg-success mb-3 px-3 py-2">Receta Digital Vigente y Firmada</span>
                <h1 class="h4 mb-2">Comprobante para el Paciente</h1>
                <p class="text-muted small mb-4">
                    Entrega este <strong>folio</strong> y <strong>código de verificación</strong> al paciente para surtir su receta en cualquier dispensador automatizado Health-Core.
                </p>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="p-3 bg-light rounded border">
                            <div class="text-muted small text-uppercase">Folio de Receta</div>
                            <div class="fs-3 fw-bold font-monospace text-primary">
                                {{ $receta['folio'] ?? 'N/A' }}
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 bg-light rounded border">
                            <div class="text-muted small text-uppercase">Código de Verificación</div>
                            <div class="fs-3 fw-bold font-monospace text-dark">
                                {{ $receta['codigo_verificacion'] ?? $receta['codigo'] ?? 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>

                <ul class="list-group list-group-flush text-start mb-4 small">
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Paciente</span>
                        <strong>{{ $paciente['nombre'] ?? 'Paciente #' . $paciente['id'] }}</strong>
                    </li>
                    @if(!empty($receta['estado']))
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Estado</span>
                            <span class="text-uppercase fw-semibold">{{ $receta['estado'] }}</span>
                        </li>
                    @endif
                    @if(!empty($receta['vence_en']))
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Vigencia hasta</span>
                            <strong>{{ $receta['vence_en'] }}</strong>
                        </li>
                    @endif
                </ul>

                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                        Imprimir comprobante
                    </button>
                    <a href="{{ route('pacientes.show', $paciente['id']) }}" class="btn btn-primary">
                        Volver al expediente
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
