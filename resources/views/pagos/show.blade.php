@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Detalles del Pago #{{ $pago->id }}</h2>

        <div class="card mb-4">
            <div class="card-body">
                <p><strong>Cliente:</strong> {{ $pago->cliente->nombres ?? $pago->cc }}</p>
                <p><strong>Cédula (CC):</strong> {{ $pago->cc }}</p>
                <p><strong>Monto:</strong> ${{ number_format($pago->pago_mensual, 2) }}</p>
                <p><strong>Fecha de Pago:</strong> {{ $pago->fecha_de_pago }}</p>
                <p><strong>Dirección IP:</strong> {{ $pago->direccion_ip_del_cliente }}</p>
            </div>
        </div>

        <a href="{{ route('pagos.index') }}" class="btn btn-secondary">Volver al Listado</a>
    </div>
@endsection