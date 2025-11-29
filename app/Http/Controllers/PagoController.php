<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PagoController extends Controller
{
    /**
     * Muestra una lista de todos los pagos.
     */
    public function index()
    {
        // Obtiene todos los pagos e incluye el cliente asociado (para mostrar el nombre)
        $pagos = Pago::with('cliente')->latest()->get();
        return view('pagos.index', compact('pagos'));
    }

    /**
     * Muestra el formulario para registrar un nuevo pago.
     */
    public function create()
    {
        // Aquí podrías pasar la lista de clientes para un dropdown, pero usaremos input simple.
        return view('pagos.create');
    }

    /**
     * Almacena un nuevo pago en la base de datos.
     */
    public function store(Request $request)
    {
        // 1. Validación de datos
        $request->validate([
            // La CC debe existir en la tabla clientes (llave foránea)
            'cc' => 'required|string|exists:clientes,cc', 
            'pago_mensual' => 'required|numeric|min:0.01',
            'fecha_de_pago' => 'required|date',
            'direccion_ip_del_cliente' => 'required|ip',
        ]);

        // 2. Creación del registro en Oracle
        Pago::create($request->all());

        // 3. Redirección
        return redirect()->route('pagos.index')->with('success', 'Pago registrado exitosamente.');
    }

    /**
     * Muestra los detalles de un pago específico.
     */
    public function show(string $id)
    {
        $pago = Pago::with('cliente')->findOrFail($id);
        return view('pagos.show', compact('pago'));
    }

    /**
     * Muestra el formulario para editar un pago.
     */
    public function edit(string $id)
    {
        $pago = Pago::findOrFail($id);
        return view('pagos.edit', compact('pago'));
    }

    /**
     * Actualiza un pago en la base de datos.
     */
    public function update(Request $request, string $id)
    {
        // 1. Validación de datos
        $request->validate([
            'cc' => 'required|string|exists:clientes,cc',
            'pago_mensual' => 'required|numeric|min:0.01',
            'fecha_de_pago' => 'required|date',
            'direccion_ip_del_cliente' => 'required|ip',
        ]);

        // 2. Búsqueda y actualización
        $pago = Pago::findOrFail($id);
        $pago->update($request->all());

        // 3. Redirección
        return redirect()->route('pagos.index')->with('success', 'Pago actualizado exitosamente.');
    }

    /**
     * Elimina un pago de la base de datos.
     */
    public function destroy(string $id)
    {
        $pago = Pago::findOrFail($id);
        $pago->delete();

        return redirect()->route('pagos.index')->with('success', 'Pago eliminado exitosamente.');
    }
}