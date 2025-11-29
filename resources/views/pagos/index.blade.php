@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Listado de Pagos</h2>
        <a href="{{ route('pagos.create') }}" class="btn btn-primary mb-3">Registrar Nuevo Pago</a>
        
        <table class="table">
            <thead>
                <tr>
                    <th>ID Pago</th>
                    <th>Cliente (CC)</th>
                    <th>Monto</th>
                    <th>Fecha de Pago</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pagos as $pago)
                    <tr>
                        <td>{{ $pago->id }}</td>
                        {{-- Muestra el nombre del cliente si la relación funciona --}}
                        <td>{{ $pago->cliente->nombres ?? $pago->cc }}</td> 
                        <td>${{ number_format($pago->pago_mensual, 2) }}</td>
                        <td>{{ $pago->fecha_de_pago }}</td>
                        <td>
                            <a href="{{ route('pagos.show', $pago->id) }}" class="btn btn-sm btn-info">Ver</a>
                            <a href="{{ route('pagos.edit', $pago->id) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('pagos.destroy', $pago->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro de eliminar este pago?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection