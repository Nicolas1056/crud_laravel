@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Detalles del Cliente: {{ $cliente->nombres }}</h2>

        <div class="card mb-4">
            <div class="card-body">
                <p><strong>Cédula (CC):</strong> {{ $cliente->cc }}</p>
                <p><strong>Nombres:</strong> {{ $cliente->nombres }}</p>
                <p><strong>Correo:</strong> {{ $cliente->correo }}</p>
                <p><strong>Dirección:</strong> {{ $cliente->direccion }}</p>
                <p><strong>Teléfono:</strong> {{ $cliente->telefono }}</p>
            </div>
        </div>

        <h3 class="mt-4">Historial de Pagos</h3>
        @if ($cliente->pagos->count() > 0)
            <table class="table">
                <thead>
                    <tr>
                        <th>Pago Mensual</th>
                        <th>Fecha de Pago</th>
                        <th>Dirección IP</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cliente->pagos as $pago)
                        <tr>
                            <td>${{ number_format($pago->pago_mensual, 2) }}</td>
                            <td>{{ $pago->fecha_de_pago }}</td>
                            <td>{{ $pago->direccion_ip_del_cliente }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Este cliente no tiene pagos registrados.</p>
        @endif

        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Volver al Listado</a>
    </div>
@endsection