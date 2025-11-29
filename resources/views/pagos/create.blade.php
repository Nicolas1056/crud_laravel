@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Registrar Nuevo Pago</h2>
        <form action="{{ route('pagos.store') }}" method="POST">
            @csrf
            
            <div class="form-group mb-3">
                <label for="cc">Cédula del Cliente (CC)</label>
                {{-- Idealmente, esto sería un dropdown select de los clientes --}}
                <input type="text" name="cc" id="cc" class="form-control" placeholder="CC del cliente" required> 
            </div>
            
            <div class="form-group mb-3">
                <label for="pago_mensual">Pago Mensual (Cuota)</label>
                <input type="number" step="0.01" name="pago_mensual" id="pago_mensual" class="form-control" required>
            </div>
            
            <div class="form-group mb-3">
                <label for="fecha_de_pago">Fecha de Pago</label>
                <input type="date" name="fecha_de_pago" id="fecha_de_pago" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            
            <div class="form-group mb-3">
                <label for="direccion_ip_del_cliente">Dirección IP del Cliente</label>
                {{-- Puedes precargar la IP del servidor con Request::ip() en el controlador --}}
                <input type="text" name="direccion_ip_del_cliente" id="direccion_ip_del_cliente" class="form-control" value="{{ request()->ip() }}" required>
            </div>
            
            <button type="submit" class="btn btn-success">Registrar Pago</button>
            <a href="{{ route('pagos.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
@endsection