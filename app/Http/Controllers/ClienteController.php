<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Muestra una lista de todos los clientes.
     */
    public function index()
    {
        // Obtiene todos los clientes de la base de datos Oracle
        $clientes = Cliente::all();
        // Carga la vista 'index' con los datos
        return view('clientes.index', compact('clientes'));
    }

    /**
     * Muestra el formulario para crear un nuevo cliente.
     */
    public function create()
    {
        return view('clientes.create');
    }

    /**
     * Almacena un nuevo cliente en la base de datos.
     */
    public function store(Request $request)
    {
        // 1. Validación de datos
        $request->validate([
            'cc' => 'required|string|unique:clientes,cc',
            'correo' => 'required|email|unique:clientes,correo',
            'nombres' => 'required|string',
            'direccion' => 'required|string',
            'telefono' => 'nullable|string',
        ]);

        // 2. Creación del registro en Oracle
        Cliente::create($request->all());

        // 3. Redirección con mensaje
        return redirect()->route('clientes.index')->with('success', 'Cliente creado exitosamente.');
    }

    /**
     * Muestra los detalles de un cliente específico.
     */
    public function show(string $cc)
    {
        // Busca el cliente por su Primary Key (CC)
        $cliente = Cliente::with('pagos')->findOrFail($cc);
        return view('clientes.show', compact('cliente'));
    }

    /**
     * Muestra el formulario para editar un cliente.
     */
    public function edit(string $cc)
    {
        $cliente = Cliente::findOrFail($cc);
        return view('clientes.edit', compact('cliente'));
    }

    /**
     * Actualiza un cliente en la base de datos.
     */
    public function update(Request $request, string $cc)
    {
        // 1. Validación de datos (ignora la CC y el correo actual al verificar unicidad)
        $request->validate([
            'correo' => 'required|email|unique:clientes,correo,'.$cc.',cc',
            'nombres' => 'required|string',
            'direccion' => 'required|string',
            'telefono' => 'nullable|string',
        ]);

        // 2. Búsqueda y actualización
        $cliente = Cliente::findOrFail($cc);
        $cliente->update($request->except('cc')); // No actualizamos la CC (Primary Key)

        // 3. Redirección
        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado exitosamente.');
    }

    /**
     * Elimina un cliente de la base de datos.
     */
    public function destroy(string $cc)
    {
        $cliente = Cliente::findOrFail($cc);
        $cliente->delete(); // Eliminará también los pagos si pusiste onDelete('cascade') en la migración.

        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado exitosamente.');
    }
}