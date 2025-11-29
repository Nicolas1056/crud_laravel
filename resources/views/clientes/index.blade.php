@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Listado de Clientes</h2>
        <a href="{{ route('clientes.create') }}" class="btn btn-primary mb-3">Crear Nuevo Cliente</a>
        
        <table class="table">
            <thead>
                <tr>
                    <th>C.C.</th>
                    <th>Nombres</th>
                    <th>Correo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($clientes as $cliente)
                    <tr>
                        <td>{{ $cliente->cc }}</td>
                        <td>{{ $cliente->nombres }}</td>
                        <td>{{ $cliente->correo }}</td>
                        <td>
                            <a href="{{ route('clientes.show', $cliente->cc) }}" class="btn btn-sm btn-info">Ver</a>
                            <a href="{{ route('clientes.edit', $cliente->cc) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('clientes.destroy', $cliente->cc) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro de eliminar este cliente?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection