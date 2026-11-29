@extends('layouts.app')

@section('title', 'Emitir Receta · Health-Core Clínico')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h4 mb-0">Emitir Receta Digital</h1>
        <p class="text-muted small mb-0">
            Paciente: <strong>{{ $paciente['nombre'] ?? 'Paciente #' . $paciente['id'] }}</strong>
            @if(!empty($paciente['curp']))
                (<code>{{ $paciente['curp'] }}</code>)
            @endif
        </p>
    </div>
    <a href="{{ route('pacientes.show', $paciente['id']) }}" class="btn btn-outline-secondary btn-sm">Volver</a>
</div>

<form method="POST" action="{{ route('recetas.store', $paciente['id']) }}">
    @csrf

    @if(count($expedientes) > 0)
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <label for="expediente_id" class="form-label fw-semibold">Consulta / Expediente asociado (opcional)</label>
                <select name="expediente_id" id="expediente_id" class="form-select">
                    <option value="">-- Sin asociar a una consulta específica --</option>
                    @foreach($expedientes as $exp)
                        @php
                            $selected = (string) old('expediente_id', $expedienteIdSeleccionado) === (string) ($exp['id'] ?? '');
                        @endphp
                        <option value="{{ $exp['id'] }}" {{ $selected ? 'selected' : '' }}>
                            #{{ $exp['id'] }} · {{ $exp['diagnostico'] ?? 'Consulta' }}
                            ({{ isset($exp['created_at']) ? \Carbon\Carbon::parse($exp['created_at'])->format('d/m/Y') : '' }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 mb-0">Catálogo de Medicamentos</h2>
            <span class="badge bg-danger-subtle text-danger-emphasis">
                Los medicamentos marcados como Controlados requieren receta regulada
            </span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Clave</th>
                        <th>Medicamento</th>
                        <th>Regulación</th>
                        <th class="text-end">Precio</th>
                        <th style="width: 140px;">Cantidad</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($medicamentos as $med)
                        @php
                            $esControlado = ! empty($med['controlado']);
                        @endphp
                        <tr class="{{ $esControlado ? 'table-warning' : '' }}">
                            <td><code>{{ $med['clave'] ?? $med['id'] }}</code></td>
                            <td class="fw-medium">{{ $med['nombre'] ?? 'Medicamento' }}</td>
                            <td>
                                @if($esControlado)
                                    <span class="badge bg-danger">Controlado</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">Estándar</span>
                                @endif
                            </td>
                            <td class="text-end">
                                ${{ number_format((float) ($med['precio'] ?? 0), 2) }}
                            </td>
                            <td>
                                <input
                                    type="number"
                                    min="0"
                                    max="100"
                                    class="form-control form-control-sm"
                                    name="cantidades[{{ $med['id'] }}]"
                                    value="{{ old('cantidades.' . $med['id'], 0) }}"
                                >
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No hay medicamentos disponibles en el catálogo del núcleo.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white d-flex justify-content-end gap-2 py-3">
            <a href="{{ route('pacientes.show', $paciente['id']) }}" class="btn btn-light">Cancelar</a>
            <button type="submit" class="btn btn-primary">
                Firmar y emitir receta
            </button>
        </div>
    </div>
</form>
@endsection
