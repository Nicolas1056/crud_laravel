@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Crear Nuevo Cliente</h2>
        <form action="{{ route('clientes.store') }}" method="POST">
            @csrf
            
            <div class="form-group mb-3">
                <label for="cc">Cédula (CC)</label>
                <input type="text" name="cc" id="cc" class="form-control" required>
            </div>
            
            <div class="form-group mb-3">
                <label for="nombres">Nombres</label>
                <input type="text" name="nombres" id="nombres" class="form-control" required>
            </div>
            
            <div class="form-group mb-3">
                <label for="correo">Correo Electrónico</label>
                <input type="email" name="correo" id="correo" class="form-control" required>
            </div>
            
            <div class="form-group mb-3">
                <label for="direccion">Dirección</label>
                <input type="text" name="direccion" id="direccion" class="form-control" required>
            </div>
            
            <div class="form-group mb-3">
                <label for="telefono">Teléfono</label>
                <input type="text" name="telefono" id="telefono" class="form-control">
            </div>
            
            <button type="submit" class="btn btn-success">Guardar Cliente</button>
            <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
@endsection