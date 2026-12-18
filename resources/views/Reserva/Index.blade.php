@extends('layouts.app')

@section('title', 'Reservas')
@section('content_header', 'Gestión de Reservas')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card card-outline card-primary mb-4 shadow-sm">
        <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <h3 class="card-title fw-bold mb-0">Listado de Reservas</h3>
            <form id="formBuscar" action="{{ route('reservas.index') }}" method="GET" class="d-flex align-items-center">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" id="inputBuscar" class="form-control" autocomplete="off"
                           placeholder="Buscar por cliente o teléfono..." value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit" title="Buscar">
                        <i class="bi bi-search"></i>
                    </button>
                    <button type="button" id="btnLimpiar" class="btn btn-outline-danger {{ request('search') ? '' : 'd-none' }}" title="Limpiar búsqueda">
                        <i class="bi bi-x-circle"></i>
                    </button>
                </div>
            </form>
            <a href="{{ route('reservas.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Nueva Reserva
            </a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Cliente</th>
                            <th>Teléfono</th>
                        </tr>
                    </thead>
                    <tbody id="cuerpoReservas">
                        @forelse($reservas as $reserva)
                            <tr>
                                <td>
                                    <a href="{{ route('reservas.show', $reserva->id) }}" class="fw-bold text-decoration-none">
                                        {{ $reserva->cliente->nombre ?? 'N/A' }}
                                    </a>
                                </td>
                                <td>{{ $reserva->cliente->telefono ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center py-4 text-muted">
                                    <i class="bi bi-journal-x fs-2 d-block mb-2"></i>
                                    No hay reservas registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div id="paginacion">
            @if($reservas->hasPages())
                <div class="card-footer border-top clearfix">
                    <div class="float-end">
                        {{ $reservas->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const form   = document.getElementById('formBuscar');
        const input  = document.getElementById('inputBuscar');
        const limpiar = document.getElementById('btnLimpiar');
        const cuerpo = document.getElementById('cuerpoReservas');
        const pie    = document.getElementById('paginacion');
        let espera, controlador;

        async function cargar(url) {
            if (controlador) controlador.abort();
            controlador = new AbortController();

            try {
                const res = await fetch(url, {
                    headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' },
                    signal: controlador.signal
                });
                if (!res.ok) return;

                const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
                const nuevoCuerpo = doc.getElementById('cuerpoReservas');
                const nuevoPie    = doc.getElementById('paginacion');
                if (!nuevoCuerpo || !nuevoPie) return;

                cuerpo.innerHTML = nuevoCuerpo.innerHTML;
                pie.innerHTML    = nuevoPie.innerHTML;
                history.replaceState(null, '', url);
            } catch (e) {
                if (e.name !== 'AbortError') console.error(e);
            }
        }

        function buscar() {
            const q = input.value.trim();
            limpiar.classList.toggle('d-none', q === '');
            const url = new URL(form.action, window.location.origin);
            if (q !== '') url.searchParams.set('search', q);
            cargar(url.toString());
        }

        input.addEventListener('input', function () {
            clearTimeout(espera);
            espera = setTimeout(buscar, 250);
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            clearTimeout(espera);
            buscar();
        });

        limpiar.addEventListener('click', function () {
            input.value = '';
            input.focus();
            buscar();
        });

        // Paginación sin recargar la página
        pie.addEventListener('click', function (e) {
            const enlace = e.target.closest('a.page-link');
            if (!enlace) return;
            e.preventDefault();
            cargar(enlace.href);
        });
    });
    </script>
@endsection