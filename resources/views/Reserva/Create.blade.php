@extends('layouts.app')

@section('title', 'Nueva Reserva')
@section('content_header', 'Registrar Reserva')

@section('content')
    <div class="card card-outline card-primary mb-4 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title fw-bold mb-0"><i class="bi bi-journal-plus me-2"></i> Formulario de Reserva</h3>
            <a href="{{ route('reservas.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Volver al listado
            </a>
        </div>

        <form action="{{ route('reservas.store') }}" method="POST">
            @csrf
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong><i class="bi bi-exclamation-triangle me-2"></i>Por favor corrige los siguientes errores:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row g-3">
                    <!-- Cliente -->
                    <div class="col-md-6">
                        <label for="idCliente" class="form-label fw-bold">Cliente <span class="text-danger">*</span></label>
                        <select name="idCliente" id="idCliente" class="form-select" required>
                            <option value="">-- Seleccionar Cliente --</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id }}" {{ old('idCliente') == $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->nombre }} {{ isset($cliente->telefono) ? '(Tel: '.$cliente->telefono.')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>


<!-- Puerto (con autocompletado) -->
<div class="col-md-6 position-relative">
    <label for="idPuerto" class="form-label fw-bold">ID Puerto</label>
    <input type="text" name="idPuerto" id="idPuerto" class="form-control"
           inputmode="numeric" autocomplete="off"
           value="{{ old('idPuerto') }}" placeholder="Ej. 15">
    <div id="listaPuertos" class="list-group position-absolute shadow"
         style="z-index: 1000; max-height: 220px; overflow-y: auto; min-width: 200px;"></div>
</div>

<script>
(function () {
    const input = document.getElementById('idPuerto');
    const lista = document.getElementById('listaPuertos');
    let espera;

    const aviso = texto => {
        const div = document.createElement('div');
        div.className = 'list-group-item text-muted';
        div.textContent = texto;
        lista.replaceChildren(div);
    };

    input.addEventListener('input', function () {
        clearTimeout(espera);
        const q = input.value.trim();
        lista.replaceChildren();
        if (!/^\d+$/.test(q)) return;

        espera = setTimeout(async () => {
            try {
                const res = await fetch(`{{ route('reservas.puertos', [], false) }}?q=${q}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (input.value.trim() !== q) return;
                if (!res.ok) return aviso('Error ' + res.status);

                const puertos = await res.json();
                if (!puertos.length) return aviso('Sin resultados');

                lista.replaceChildren(...puertos.map(id => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'list-group-item list-group-item-action';
                    btn.textContent = id;
                    btn.onclick = () => { input.value = id; lista.replaceChildren(); };
                    return btn;
                }));
            } catch (e) {
                console.error(e);
                aviso('No se pudo consultar los puertos');
            }
        }, 250);
    });

    document.addEventListener('click', e => {
        if (e.target !== input && !lista.contains(e.target)) lista.replaceChildren();
    });
})();
</script>

                    <!-- Serie -->
                    <div class="col-md-6">
                        <label for="serie" class="form-label fw-bold">Serie</label>
                        <input type="text" name="serie" id="serie" class="form-control" maxlength="50" value="{{ old('serie') }}" placeholder="Ej: SN-981273">
                    </div>

                    <!-- Plan R -->
                    <div class="col-md-4">
                        <label for="idPlanr" class="form-label fw-bold">Plan R</label>
                        <select name="idPlanr" id="idPlanr" class="form-select">
                            <option value="">-- Seleccionar Plan R --</option>
                            @foreach($planesR as $planr)
                                <option value="{{ $planr->id }}" {{ old('idPlanr') == $planr->id ? 'selected' : '' }}>
                                    {{ $planr->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Plan W -->
                    <div class="col-md-4">
                        <label for="idPlanw" class="form-label fw-bold">Plan W</label>
                        <select name="idPlanw" id="idPlanw" class="form-select">
                            <option value="">-- Seleccionar Plan W --</option>
                            @foreach($planesW as $planw)
                                <option value="{{ $planw->id }}" {{ old('idPlanw') == $planw->id ? 'selected' : '' }}>
                                    {{ $planw->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Plan T -->
                    <div class="col-md-4">
                        <label for="idPlant" class="form-label fw-bold">Plan T</label>
                        <select name="idPlant" id="idPlant" class="form-select">
                            <option value="">-- Seleccionar Plan T --</option>
                            @foreach($planesT as $plant)
                                <option value="{{ $plant->id }}" {{ old('idPlant') == $plant->id ? 'selected' : '' }}>
                                    {{ $plant->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

<!-- Estado (1 = Activo, 0 = Inactivo) -->
<div class="col-md-4">
    <label class="form-label fw-bold d-block">Estado</label>
    @php $estadoVal = (int) old('estado', $reserva->estado ?? 1); @endphp
    <input type="hidden" name="estado" value="0">
    <div class="btn-group w-100" role="group" aria-label="Seleccionar Estado">
        <input type="radio" class="btn-check" name="estado" id="estado_inactivo" value="0" {{ $estadoVal === 0 ? 'checked' : '' }}>
        <label class="btn btn-outline-secondary" for="estado_inactivo">Inactivo</label>

        <input type="radio" class="btn-check" name="estado" id="estado_activo" value="1" {{ $estadoVal === 1 ? 'checked' : '' }}>
        <label class="btn btn-outline-success" for="estado_activo">Activo</label>
    </div>
</div>

                    <!-- Fibra -->
                    <div class="col-md-3">
                        <label for="fibra" class="form-label fw-bold">Fibra</label>
                        <input type="text" name="fibra" id="fibra" class="form-control" maxlength="250" value="{{ old('fibra') }}" placeholder="Detalles de fibra">
                    </div>

                    <!-- TV (1 = Tiene, 0 = No tiene) -->
<div class="col-md-4">
    <label class="form-label fw-bold d-block">TV</label>
    @php $tvVal = (int) old('tv', $reserva->tv ?? 0); @endphp
    <input type="hidden" name="tv" value="0">
    <div class="btn-group w-100" role="group" aria-label="Seleccionar TV">
        <input type="radio" class="btn-check" name="tv" id="tv_no" value="0" {{ $tvVal === 0 ? 'checked' : '' }}>
        <label class="btn btn-outline-secondary" for="tv_no">No tiene</label>

        <input type="radio" class="btn-check" name="tv" id="tv_si" value="1" {{ $tvVal === 1 ? 'checked' : '' }}>
        <label class="btn btn-outline-primary" for="tv_si">Tiene</label>
    </div>
</div>

<!-- Teléfono (1 = Tiene, 0 = No tiene) -->
<div class="col-md-4">
    <label class="form-label fw-bold d-block">Teléfono</label>
    @php $telVal = (int) old('tel', $reserva->tel ?? 0); @endphp
    <input type="hidden" name="tel" value="0">
    <div class="btn-group w-100" role="group" aria-label="Seleccionar Teléfono">
        <input type="radio" class="btn-check" name="tel" id="tel_no" value="0" {{ $telVal === 0 ? 'checked' : '' }}>
        <label class="btn btn-outline-secondary" for="tel_no">No tiene</label>

        <input type="radio" class="btn-check" name="tel" id="tel_si" value="1" {{ $telVal === 1 ? 'checked' : '' }}>
        <label class="btn btn-outline-primary" for="tel_si">Tiene</label>
    </div>
</div>

<!-- Mora (1 = Tiene, 0 = No tiene) -->
<div class="col-md-4">
    <label class="form-label fw-bold d-block">Mora</label>
    @php $moraVal = (int) old('mora', $reserva->mora ?? 0); @endphp
    <input type="hidden" name="mora" value="0">
    <div class="btn-group w-100" role="group" aria-label="Seleccionar Mora">
        <input type="radio" class="btn-check" name="mora" id="mora_no" value="0" {{ $moraVal === 0 ? 'checked' : '' }}>
        <label class="btn btn-outline-secondary" for="mora_no">No tiene</label>

        <input type="radio" class="btn-check" name="mora" id="mora_si" value="1" {{ $moraVal === 1 ? 'checked' : '' }}>
        <label class="btn btn-outline-danger" for="mora_si">Tiene</label>
    </div>
</div>
                </div>
            </div>

            <div class="card-footer text-end">
                <a href="{{ route('reservas.index') }}" class="btn btn-outline-secondary me-2">Cancelar</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Registrar Reserva</button>
            </div>
        </form>
    </div>
@endsection