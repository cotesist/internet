@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar Plan T #{{ $planT->id }}</h2>

    <form action="{{ route('planes_t.update', $planT->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nombre" class="form-label">Nombre del Plan T</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $planT->nombre) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <input type="text" name="descripcion" class="form-control" value="{{ old('descripcion', $planT->descripcion) }}">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar Plan T</button>
        <a href="{{ route('planes_t.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection