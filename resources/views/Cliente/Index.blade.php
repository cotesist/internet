@extends('layouts.app')

@section('title', 'Clientes')
@section('content_header', 'Gestión de Clientes')

@section('content')
    {{-- Alerta de éxito --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Tarjeta Principal --}}
    <div class="card card-outline card-primary mb-4 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h3 class="card-title fw-bold mb-0">Listado de Clientes</h3>

            <div class="d-flex align-items-center gap-2">
                <!-- Buscador -->
                <form id="formBuscar" action="{{ route('clientes.index') }}" method="GET" class="d-flex align-items-center">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" id="inputBuscar" class="form-control" autocomplete="off"
                               placeholder="Buscar cliente..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit" title="Buscar">
                            <i class="bi bi-search"></i>
                        </button>
                        <button type="button" id="btnLimpiar" class="btn btn-outline-danger {{ request('search') ? '' : 'd-none' }}" title="Limpiar búsqueda">
                            <i class="bi bi-x-circle"></i>
                        </button>
                    </div>
                </form>

                <a href="{{ route('clientes.create') }}" class="btn btn-primary btn-sm text-nowrap">
                    <i class="bi bi-person-plus-fill me-1"></i> Nuevo Cliente
                </a>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 80px"># ID</th>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th>Celular</th>
                            <th style="width: 150px" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="cuerpoClientes">
                        @forelse($clientes as $cliente)
                            <tr>
                                <td><span class="fw-bold">#{{ $cliente->id }}</span></td>
                                <td>{{ $cliente->nombre }}</td>
                                <td>
                                    @if($cliente->telefono)
                                        <i class="bi bi-telephone text-secondary me-1"></i>{{ $cliente->telefono }}
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($cliente->celular)
                                        <i class="bi bi-phone text-secondary me-1"></i>{{ $cliente->celular }}
                                    @else
                                        <span class="badge bg-secondary">Sin celular</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-outline-info" title="Editar">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('clientes.destroy', $cliente) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Eliminar" onclick="return confirm('¿Está seguro de eliminar a {{ $cliente->nombre }}?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-people fs-2 d-block mb-2"></i>
                                    {{ request('search') ? 'No se encontraron clientes que coincidan con la búsqueda.' : 'No hay clientes registrados en el sistema.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Paginación (mantiene la búsqueda) --}}
        <div id="paginacion">
            @if($clientes->hasPages())
                <div class="card-footer border-top clearfix">
                    <div class="float-end">
                        {{ $clientes->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const form    = document.getElementById('formBuscar');
        const input   = document.getElementById('inputBuscar');
        const limpiar = document.getElementById('btnLimpiar');
        const cuerpo  = document.getElementById('cuerpoClientes');
        const pie     = document.getElementById('paginacion');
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
                const nuevoCuerpo = doc.getElementById('cuerpoClientes');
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