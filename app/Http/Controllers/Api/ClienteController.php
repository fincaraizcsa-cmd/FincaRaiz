<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClienteResource;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $query = Cliente::with('tipo');

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('p_nombre', 'like', "%{$buscar}%")
                  ->orWhere('p_apellido', 'like', "%{$buscar}%")
                  ->orWhere('correo', 'like', "%{$buscar}%")
                  ->orWhere('documento', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('ciudad'))
            $query->where('ciudad', 'like', "%{$request->ciudad}%");

        $clientes = $query->orderByDesc('id_cliente')->paginate(10);

        return ClienteResource::collection($clientes);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'p_nombre'         => 'required|max:50',
            's_nombre'         => 'nullable|max:50',
            'p_apellido'       => 'required|max:50',
            's_apellido'       => 'nullable|max:50',
            'celular'          => 'required|max:20',
            'correo'           => 'required|email|max:100|unique:clientes,correo',
            'direccion'        => 'nullable|max:150',
            'ciudad'           => 'nullable|max:100',
            'documento'        => 'nullable|max:30|unique:clientes,documento',
            'fecha_nacimiento' => 'nullable|date',
            'id_tipo_cliente'  => 'nullable|integer|exists:tipo_cliente,id_tipo_cliente',
        ]);

        $cliente = Cliente::create($data);

        return (new ClienteResource($cliente))
            ->response()
            ->setStatusCode(201);
    }

    public function show($id)
    {
        $cliente = Cliente::with('tipo', 'solicitudes')->findOrFail($id);
        return new ClienteResource($cliente);
    }

    public function update(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id);

        $data = $request->validate([
            'p_nombre'         => 'sometimes|required|max:50',
            's_nombre'         => 'nullable|max:50',
            'p_apellido'       => 'sometimes|required|max:50',
            's_apellido'       => 'nullable|max:50',
            'celular'          => 'sometimes|required|max:20',
            'correo'           => "sometimes|required|email|max:100|unique:clientes,correo,{$id},id_cliente",
            'direccion'        => 'nullable|max:150',
            'ciudad'           => 'nullable|max:100',
            'documento'        => "nullable|max:30|unique:clientes,documento,{$id},id_cliente",
            'fecha_nacimiento' => 'nullable|date',
            'id_tipo_cliente'  => 'nullable|integer|exists:tipo_cliente,id_tipo_cliente',
        ]);

        $cliente->update($data);

        return new ClienteResource($cliente->load('tipo'));
    }

    public function destroy($id)
    {
        Cliente::findOrFail($id)->delete();
        return response()->json(['mensaje' => 'Cliente eliminado correctamente'], 200);
    }
}
