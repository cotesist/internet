@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Registrar Nuevo Plan T</h2>

    <form action="{{ route('planes_t.store') }}" method="POST">
        @csrf
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nombre" class="form-label">Nombre del Plan T</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <input type="text" name="descripcion" class="form-control" value="{{ old('descripcion') }}">
            </div>
        </div>

        <button type="submit" class="btn btn-success">Guardar Plan T</button>
        <a href="{{ route('planes_t.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection