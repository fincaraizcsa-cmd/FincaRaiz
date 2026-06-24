<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SolicitudResource;
use App\Models\Solicitud;
use Illuminate\Http\Request;

class SolicitudController extends Controller
{
    public function index(Request $request)
    {
        $query = Solicitud::with('cliente', 'inmueble');

        if ($request->filled('estado'))
            $query->where('estado', $request->estado);

        if ($request->filled('tipo'))
            $query->where('tipo_solicitud', $request->tipo);

        if ($request->filled('id_inmueble'))
            $query->where('id_inmueble', $request->id_inmueble);

        $solicitudes = $query->orderByDesc('id_solicitud')->paginate(10);

        return SolicitudResource::collection($solicitudes);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_cliente'     => 'nullable|integer|exists:clientes,id_cliente',
            'id_inmueble'    => 'required|integer|exists:inmuebles,id_inmueble',
            'tipo_solicitud' => 'required|in:compra,arriendo,visita',
            'mensaje'        => 'nullable|string|max:2000',
        ]);

        $data['estado'] = 'pendiente';
        $solicitud = Solicitud::create($data);

        return (new SolicitudResource($solicitud->load('cliente', 'inmueble')))
            ->response()
            ->setStatusCode(201);
    }

    public function show($id)
    {
        $solicitud = Solicitud::with('cliente', 'inmueble')->findOrFail($id);
        return new SolicitudResource($solicitud);
    }

    public function update(Request $request, $id)
    {
        $solicitud = Solicitud::findOrFail($id);

        $data = $request->validate([
            'tipo_solicitud' => 'sometimes|required|in:compra,arriendo,visita',
            'mensaje'        => 'nullable|string|max:2000',
            'estado'         => 'sometimes|required|in:pendiente,aprobada,rechazada',
        ]);

        $solicitud->update($data);

        return new SolicitudResource($solicitud->load('cliente', 'inmueble'));
    }

    public function destroy($id)
    {
        Solicitud::findOrFail($id)->delete();
        return response()->json(['mensaje' => 'Solicitud eliminada correctamente'], 200);
    }
}
