@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar Equipo #{{ $equipo->id }}</h2>

    <form action="{{ route('equipos.update', $equipo->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nombre" class="form-label">Nombre del Equipo</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $equipo->nombre) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="ip" class="form-label">Dirección IP</label>
                <input type="text" name="ip" class="form-control" value="{{ old('ip', $equipo->ip) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="idUra" class="form-label">URA</label>
                <select name="idUra" class="form-select">
                    <option value="">Seleccione una URA</option>
                    @foreach($uras as $ura)
                        <option value="{{ $ura->id }}" {{ old('idUra', $equipo->idUra) == $ura->id ? 'selected' : '' }}>
                            {{ $ura->nombre ?? 'URA '.$ura->id }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label for="idServicio" class="form-label">Servicio</label>
                <select name="idServicio" class="form-select">
                    <option value="">Seleccione un Servicio</option>
                    @foreach($servicios as $servicio)
                        <option value="{{ $servicio->id }}" {{ old('idServicio', $equipo->idServicio) == $servicio->id ? 'selected' : '' }}>
                            {{ $servicio->nombre ?? 'Servicio '.$servicio->id }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Campo agregado: Usuario Registrado/Responsable -->
            <div class="col-md-6 mb-3">
                <label for="idUser" class="form-label">Usuario Asignado / Creador</label>
                <select name="idUser" class="form-select">
                    <option value="">Sin asignar / Sistema</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('idUser', $equipo->idUser) == $user->id ? 'selected' : '' }}>
                            {{ $user->name ?? $user->email }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label for="user" class="form-label">Usuario Acceso</label>
                <input type="text" name="user" class="form-control" value="{{ old('user', $equipo->user) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="passw" class="form-label">Contraseña Acceso</label>
                <input type="password" name="passw" class="form-control" value="{{ old('passw', $equipo->passw) }}">
            </div>

            <div class="col-md-3 mb-3">
                <label for="latitud" class="form-label">Latitud</label>
                <input type="text" name="latitud" class="form-control" value="{{ old('latitud', $equipo->latitud) }}">
            </div>

            <div class="col-md-3 mb-3">
                <label for="longitud" class="form-label">Longitud</label>
                <input type="text" name="longitud" class="form-control" value="{{ old('longitud', $equipo->longitud) }}">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar Equipo</button>
        <a href="{{ route('equipos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection