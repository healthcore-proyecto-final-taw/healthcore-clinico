@extends('layouts.app')

@section('title', 'Recargar Cobertura · Health-Core Clínico')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="h4 mb-0">Recargar Cobertura Médica</h1>
                <p class="text-muted small mb-0">
                    Paciente: <strong>{{ $paciente['nombre'] ?? 'Paciente #' . $paciente['id'] }}</strong>
                    @if(isset($paciente['cobertura']))
                        · Saldo actual: <strong>${{ number_format((float) $paciente['cobertura'], 2) }}</strong>
                    @endif
                </p>
            </div>
            <a href="{{ route('pacientes.show', $paciente['id']) }}" class="btn btn-outline-secondary btn-sm">Volver</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('recargas.store', $paciente['id']) }}" id="recargaForm">
                    @csrf
                    <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', $idempotencyKey) }}">

                    <div class="mb-3">
                        <label for="monto" class="form-label">Monto a recargar (MXN)</label>
                        <input
                            type="number"
                            step="0.01"
                            min="1"
                            max="100000"
                            class="form-control @error('monto') is-invalid @enderror"
                            id="monto"
                            name="monto"
                            value="{{ old('monto', '500.00') }}"
                            required
                            autofocus
                        >
                        @error('monto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="alert alert-light border small text-muted mb-4">
                        Protección contra doble clic activa: esta operación usa la clave única
                        <code>{{ old('idempotency_key', $idempotencyKey) }}</code> (<code>Idempotency-Key</code>).
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('pacientes.show', $paciente['id']) }}" class="btn btn-light">Cancelar</a>
                        <button type="submit" class="btn btn-success" id="btnRecargar">
                            Aplicar recarga
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('recargaForm')?.addEventListener('submit', function () {
        const btn = document.getElementById('btnRecargar');
        if (btn) {
            btn.disabled = true;
            btn.textContent = 'Procesando...';
        }
    });
</script>
@endpush
