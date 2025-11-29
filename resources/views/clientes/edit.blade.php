@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Editar Cliente: {{ $cliente->nombres }}</h2>
        <form action="{{ route('clientes.update', $cliente->cc) }}" method="POST">
            @csrf
            @method('PUT') 
            
            {{-- La CC se suele deshabilitar o poner oculta ya que es la PK --}}
            <div class="form-group mb-3">
                <label for="cc">Cédula (CC)</label>
                <input type="text" name="cc" id="cc" class="form-control" value="{{ $cliente->cc }}" disabled>
            </div>
            
            <div class="form-group mb-3">
                <label for="nombres">Nombres</label>
                <input type="text" name="nombres" id="nombres" class="form-control" value="{{ $cliente->nombres }}" required>
            </div>
            
            <div class="form-group mb-3">
                <label for="correo">Correo Electrónico</label>
                <input type="email" name="correo" id="correo" class="form-control" value="{{ $cliente->correo }}" required>
            </div>
            
            <div class="form-group mb-3">
                <label for="direccion">Dirección</label>
                <input type="text" name="direccion" id="direccion" class="form-control" value="{{ $cliente->direccion }}" required>
            </div>
            
            <div class="form-group mb-3">
                <label for="telefono">Teléfono</label>
                <input type="text" name="telefono" id="telefono" class="form-control" value="{{ $cliente->telefono }}">
            </div>
            
            <button type="submit" class="btn btn-success">Actualizar Cliente</button>
            <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
@endsection