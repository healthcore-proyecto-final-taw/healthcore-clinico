@extends('layouts.app')

@section('title', 'Iniciar sesión · Health-Core Clínico')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h1 class="h4 mb-1">Acceso Médico</h1>
                <p class="text-muted small mb-4">
                    Inicia sesión con tus credenciales registradas en Health-Core.
                </p>

                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo electrónico</label>
                        <input
                            type="email"
                            class="form-control @error('correo') is-invalid @enderror"
                            id="correo"
                            name="correo"
                            value="{{ old('correo') }}"
                            placeholder="medico@healthcore.local"
                            required
                            autofocus
                        >
                        @error('correo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Contraseña</label>
                        <input
                            type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            id="password"
                            name="password"
                            required
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Iniciar sesión
                    </button>
                </form>

                @if(config('services.core.mock'))
                    <div class="alert alert-info small mt-4 mb-0">
                        <strong>Modo Mock activo:</strong> puedes iniciar sesión con cualquier correo y contraseña de prueba.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
