@extends('layouts.app')

@section('title', 'Panel Médico · Health-Core Clínico')

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h1 class="h4 mb-1">
                        Bienvenido, {{ session('medico_data.nombre', 'Médico') }}
                    </h1>
                    <p class="text-muted mb-0">
                        {{ session('medico_data.email', session('medico_data.correo')) }}
                        @if(session('medico_data.cedula'))
                            · Cédula: <code>{{ session('medico_data.cedula') }}</code>
                        @endif
                    </p>
                </div>

                <div class="text-md-end">
                    <span class="badge bg-primary-subtle text-primary-emphasis px-3 py-2">
                        Nodo: {{ session('nodo_data.nombre', 'Centro Clínico') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted">Estado del Nodo</h2>
                <ul class="list-unstyled small mb-0 mt-3">
                    <li class="mb-2"><strong>URL Núcleo:</strong> <code>{{ config('services.core.url') }}</code></li>
                    <li class="mb-2"><strong>Sesión:</strong> <code>{{ config('session.driver') }}</code></li>
                    <li>
                        <strong>Modo Mock:</strong>
                        <span class="badge {{ config('services.core.mock') ? 'bg-warning text-dark' : 'bg-success' }}">
                            {{ config('services.core.mock') ? 'Activo' : 'Núcleo Real' }}
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted mb-3">Módulos Clínicos</h2>
                <p class="text-muted small mb-3">
                    Busca pacientes por CURP, consulta su historial clínico y registra nuevas consultas médicas.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('pacientes.index') }}" class="btn btn-primary">
                        Buscar paciente por CURP
                    </a>
                    <a href="{{ route('pacientes.create') }}" class="btn btn-outline-primary">
                        Registrar nuevo paciente
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
