<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InmuebleResource;
use App\Models\Inmueble;
use Illuminate\Http\Request;

class InmuebleController extends Controller
{
    public function index(Request $request)
    {
        $query = Inmueble::with('imagenes', 'tipo', 'negocio', 'asesor');

        if ($request->filled('ciudad'))
            $query->where('ciudad', 'like', "%{$request->ciudad}%");

        if ($request->filled('tipo'))
            $query->where('id_tipo_inmueble', $request->tipo);

        if ($request->filled('negocio'))
            $query->where('id_tipo_negocio', $request->negocio);

        if ($request->filled('min'))
            $query->where('valor', '>=', $request->min);

        if ($request->filled('max'))
            $query->where('valor', '<=', $request->max);

        if ($request->filled('habitaciones'))
            $query->where('habitaciones', '>=', $request->habitaciones);

        if ($request->filled('estado'))
            $query->where('estado', $request->estado);

        $inmuebles = $query->orderByDesc('id_inmueble')->paginate(10);

        return InmuebleResource::collection($inmuebles);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo'           => 'required|max:150',
            'id_tipo_inmueble' => 'required|integer|exists:tipo_inmueble,id_tipo_inmueble',
            'id_tipo_negocio'  => 'required|integer|exists:tipo_negocio,id_tipo_negocio',
            'direccion'        => 'nullable|max:150',
            'ciudad'           => 'nullable|max:100',
            'barrio'           => 'nullable|max:100',
            'estrato'          => 'nullable|integer|min:1|max:6',
            'valor'            => 'required|numeric|min:0',
            'administracion'   => 'nullable|numeric|min:0',
            'area'             => 'nullable|numeric|min:0',
            'habitaciones'     => 'nullable|integer|min:0',
            'banos'            => 'nullable|integer|min:0',
            'garajes'          => 'nullable|integer|min:0',
            'antiguedad'       => 'nullable|integer|min:0',
            'descripcion'      => 'nullable|string|max:5000',
            'latitud'          => 'nullable|numeric|between:-90,90',
            'longitud'         => 'nullable|numeric|between:-180,180',
            'estado'           => 'required|in:disponible,vendido,arrendado,reservado,pausado',
            'id_asesor'        => 'nullable|integer|exists:usuarios,id_usuario',
            'video_url'        => 'nullable|url|max:255',
        ]);

        $inmueble = Inmueble::create($data);

        return (new InmuebleResource($inmueble->load('tipo', 'negocio')))
            ->response()
            ->setStatusCode(201);
    }

    public function show($id)
    {
        $inmueble = Inmueble::with('imagenes', 'tipo', 'negocio', 'asesor')->findOrFail($id);
        return new InmuebleResource($inmueble);
    }

    public function update(Request $request, $id)
    {
        $inmueble = Inmueble::findOrFail($id);

        $data = $request->validate([
            'titulo'           => 'sometimes|required|max:150',
            'id_tipo_inmueble' => 'sometimes|required|integer|exists:tipo_inmueble,id_tipo_inmueble',
            'id_tipo_negocio'  => 'sometimes|required|integer|exists:tipo_negocio,id_tipo_negocio',
            'direccion'        => 'nullable|max:150',
            'ciudad'           => 'nullable|max:100',
            'barrio'           => 'nullable|max:100',
            'estrato'          => 'nullable|integer|min:1|max:6',
            'valor'            => 'sometimes|required|numeric|min:0',
            'administracion'   => 'nullable|numeric|min:0',
            'area'             => 'nullable|numeric|min:0',
            'habitaciones'     => 'nullable|integer|min:0',
            'banos'            => 'nullable|integer|min:0',
            'garajes'          => 'nullable|integer|min:0',
            'antiguedad'       => 'nullable|integer|min:0',
            'descripcion'      => 'nullable|string|max:5000',
            'latitud'          => 'nullable|numeric|between:-90,90',
            'longitud'         => 'nullable|numeric|between:-180,180',
            'estado'           => 'sometimes|required|in:disponible,vendido,arrendado,reservado,pausado',
            'id_asesor'        => 'nullable|integer|exists:usuarios,id_usuario',
            'video_url'        => 'nullable|url|max:255',
        ]);

        $inmueble->update($data);

        return new InmuebleResource($inmueble->load('tipo', 'negocio'));
    }

    public function destroy($id)
    {
        Inmueble::findOrFail($id)->delete();
        return response()->json(['mensaje' => 'Inmueble eliminado correctamente'], 200);
    }
}
