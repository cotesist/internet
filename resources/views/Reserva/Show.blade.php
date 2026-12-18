@extends('layouts.app')

@section('title', 'Perfil del Cliente')
@section('content_header', 'Perfil del Cliente')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @php
        $activo = (int) $reserva->estado === 1;
        $puerto = $reserva->puerto;
        $observaciones = $reserva->observaciones->sortByDesc('fecha');
    @endphp

    <div class="card card-outline card-primary mb-4 shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h3 class="card-title fw-bold mb-0">Perfil del Cliente</h3>
            <a href="{{ route('reservas.index') }}" class="btn btn-light btn-sm rounded-pill px-3">Volver</a>
        </div>

        <div class="card-body">
            <h3 class="text-primary mb-3">Cliente: {{ $reserva->cliente->nombre ?? 'N/A' }}</h3>
            <h4 class="text-primary mb-4">
                Estado:
                @if($activo)
                    <span class="badge text-bg-success fs-6 ms-1">ACTIVO</span>
                @else
                    <span class="badge text-bg-secondary fs-6 ms-1">NO ACTIVO</span>
                @endif
            </h4>

            {{-- Datos --}}
            <div class="bg-body-tertiary rounded p-3 mb-4">
                <div class="row g-4">
                    <div class="col-6 col-md-3">
                        <div class="text-muted small">Teléfono</div>
                        <div class="fw-bold">{{ $reserva->cliente->telefono ?? '-' }}</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small">Dirección</div>
                        <div class="fw-bold">{{ $reserva->cliente->direccion ?? '-' }}</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small">Plan</div>
                        <div class="fw-bold text-success">
                            {{ $reserva->planR->nombre ?? '-' }}
                            @if($reserva->planW) <span class="text-muted">/</span> {{ $reserva->planW->nombre }} @endif
                            @if($reserva->planT) <span class="text-muted">/</span> {{ $reserva->planT->nombre }} @endif
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small">Fibra</div>
                        <div class="fw-bold text-success">{{ $reserva->fibra ?: '-' }}</div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="text-muted small">Ubicación OLT</div>
                        <div class="fw-bold">
                            @if($puerto)
                                <span class="badge text-bg-secondary">{{ $puerto->equipo->nombre ?? 'Sin equipo' }}</span>
                                PON: {{ $puerto->pon }} | P: {{ $puerto->puerto }}
                            @else
                                -
                            @endif
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small">Telefonía</div>
                        <div class="fw-bold">{{ $reserva->tel ? 'Sí' : 'No' }}</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small">Televisión</div>
                        <div class="fw-bold">{{ $reserva->tv ? 'Sí' : 'No' }}</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small">Serie</div>
                        <div class="fw-bold">{{ $reserva->serie ?: '-' }}</div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="text-muted small">Mora</div>
                        <div class="fw-bold">
                            @if($reserva->mora) <span class="text-danger">Sí</span> @else No @endif
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small">Líneas</div>
                        <div class="fw-bold">
                            {{ $reserva->lineas->pluck('telefono')->implode(', ') ?: '-' }}
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small">Registrado por</div>
                        <div class="fw-bold">{{ $reserva->user->name ?? $reserva->user->nombre ?? $reserva->user->usuario ?? 'Sistema' }}</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-muted small">Fecha de registro</div>
                        <div class="fw-bold">{{ optional($reserva->fecha_registro)->format('d/m/Y H:i') }}</div>
                    </div>

                    <div class="col-12">
                        <div class="text-muted small">Observaciones</div>
                        @forelse($observaciones as $obs)
                            <div class="fw-bold text-break">
                                {{ $obs->texto }}
                                @if($obs->fecha)
                                    <span class="text-muted fw-normal small">({{ \Illuminate\Support\Carbon::parse($obs->fecha)->format('d/m/Y H:i') }})</span>
                                @endif
                            </div>
                        @empty
                            <div class="fw-bold">-</div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Acciones --}}
            <h6 class="fw-bold pb-2 border-bottom mb-3">Acciones de Gestión</h6>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('reservas.edit', $reserva->id) }}" class="btn btn-outline-warning">
                    <i class="bi bi-pencil me-1"></i> Editar
                </a>

                <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalLinea">
                    <i class="bi bi-telephone-plus me-1"></i> Crear línea
                </button>
                <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalObservacion">
                    <i class="bi bi-chat-left-text me-1"></i> Crear observación
                </button>

                {{-- Acciones de equipo: pendientes de conectar --}}
                <button type="button" class="btn btn-outline-secondary" data-accion="Reiniciar"><i class="bi bi-arrow-repeat me-1"></i> Reiniciar</button>
                <button type="button" class="btn btn-outline-info" data-accion="Parámetros"><i class="bi bi-gear me-1"></i> Parámetros</button>
                <button type="button" class="btn btn-outline-primary" data-accion="Estado"><i class="bi bi-bar-chart me-1"></i> Estado</button>
                <button type="button" class="btn btn-outline-success" data-accion="Cambiar Plan"><i class="bi bi-clipboard-check me-1"></i> Cambiar Plan</button>
                <button type="button" class="btn btn-outline-secondary" data-accion="Remoto"><i class="bi bi-globe me-1"></i> Remoto</button>
                <button type="button" class="btn btn-outline-danger" data-accion="Cortar"><i class="bi bi-scissors me-1"></i> Cortar</button>
                <button type="button" class="btn btn-outline-success" data-accion="Habilitar"><i class="bi bi-lightning-charge me-1"></i> Habilitar</button>

                <form action="{{ route('reservas.destroy', $reserva->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger" onclick="return confirm('¿Desea eliminar esta reserva?')">
                        <i class="bi bi-trash me-1"></i> Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal: Nueva Línea --}}
    <div class="modal fade" id="modalLinea" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('lineas.store') }}" method="POST" class="modal-content">
                @csrf
                <input type="hidden" name="idReserva" value="{{ $reserva->id }}">
                <input type="hidden" name="_origen" value="linea">

                <div class="modal-header">
                    <h5 class="modal-title">Nueva Línea</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if ($errors->any() && old('_origen') === 'linea')
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="mb-3">
                        <label for="lineaTelefono" class="form-label">Teléfono <span class="text-danger">*</span></label>
                        <input type="number" name="telefono" id="lineaTelefono" class="form-control"
                               value="{{ old('_origen') === 'linea' ? old('telefono') : '' }}" placeholder="Ej. 71234567" required>
                    </div>
                    <div class="mb-3">
                        <label for="lineaClave" class="form-label">Clave <span class="text-danger">*</span></label>
                        <input type="text" name="clave" id="lineaClave" class="form-control"
                               value="{{ old('_origen') === 'linea' ? old('clave') : '' }}" maxlength="10" placeholder="Máximo 10 caracteres" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Guardar Línea</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal: Nueva Observación --}}
    <div class="modal fade" id="modalObservacion" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('observaciones.store') }}" method="POST" class="modal-content">
                @csrf
                <input type="hidden" name="idReserva" value="{{ $reserva->id }}">
                <input type="hidden" name="fecha" value="{{ now()->format('Y-m-d\TH:i') }}">
                <input type="hidden" name="_origen" value="observacion">

                <div class="modal-header">
                    <h5 class="modal-title">Nueva Observación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if ($errors->any() && old('_origen') === 'observacion')
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="mb-3">
                        <label for="obsTexto" class="form-label">Detalle / Texto <span class="text-danger">*</span></label>
                        <textarea name="texto" id="obsTexto" rows="4" class="form-control"
                                  placeholder="Escribe aquí la observación..." required>{{ old('_origen') === 'observacion' ? old('texto') : '' }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Guardar Observación</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Acciones de equipo todavía sin conectar
        document.querySelectorAll('[data-accion]').forEach(btn => {
            btn.addEventListener('click', () => alert('La acción "' + btn.dataset.accion + '" aún no está configurada.'));
        });

        // Si hubo errores de validación, reabre el modal correspondiente
        @if ($errors->any() && old('_origen') === 'linea')
            new bootstrap.Modal(document.getElementById('modalLinea')).show();
        @elseif ($errors->any() && old('_origen') === 'observacion')
            new bootstrap.Modal(document.getElementById('modalObservacion')).show();
        @endif
    });
    </script>
@endsection