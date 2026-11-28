@extends('layouts.app')

@section('title', 'Inicio · Health-Core Clínico')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h1 class="h4 mb-2">Centro Clínico Health-Core</h1>
                <p class="text-muted mb-4">
                    Nodo periférico de atención médica conectado al núcleo central.
                </p>

                <ul class="list-group list-group-flush mb-3">
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Driver de sesión</span>
                        <code>{{ config('session.driver') }}</code>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">URL del Núcleo</span>
                        <code>{{ config('services.core.url') }}</code>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span class="text-muted">Modo Mock</span>
                        <span class="badge {{ config('services.core.mock') ? 'bg-warning text-dark' : 'bg-success' }}">
                            {{ config('services.core.mock') ? 'Activo (datos de ejemplo)' : 'Inactivo (núcleo real)' }}
                        </span>
                    </li>
                </ul>

                <p class="small text-muted mb-0">
                    Base lista para el módulo de autenticación médica (Commit 2).
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
