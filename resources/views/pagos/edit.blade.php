@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Editar Pago #{{ $pago->id }}</h2>
        <form action="{{ route('pagos.update', $pago->id) }}" method="POST">
            @csrf
            @method('PUT') 
            
            <div class="form-group mb-3">
                <label for="cc">Cédula del Cliente (CC)</label>
                <input type="text" name="cc" id="cc" class="form-control" value="{{ $pago->cc }}" required> 
            </div>
            
            <div class="form-group mb-3">
                <label for="pago_mensual">Pago Mensual (Cuota)</label>
                <input type="number" step="0.01" name="pago_mensual" id="pago_mensual" class="form-control" value="{{ $pago->pago_mensual }}" required>
            </div>
            
            <div class="form-group mb-3">
                <label for="fecha_de_pago">Fecha de Pago</label>
                <input type="date" name="fecha_de_pago" id="fecha_de_pago" class="form-control" value="{{ $pago->fecha_de_pago }}" required>
            </div>
            
            <div class="form-group mb-3">
                <label for="direccion_ip_del_cliente">Dirección IP del Cliente</label>
                <input type="text" name="direccion_ip_del_cliente" id="direccion_ip_del_cliente" class="form-control" value="{{ $pago->direccion_ip_del_cliente }}" required>
            </div>
            
            <button type="submit" class="btn btn-success">Actualizar Pago</button>
            <a href="{{ route('pagos.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
@endsection