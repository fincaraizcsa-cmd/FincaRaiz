<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SolicitudResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id_solicitud,
            'tipo_solicitud' => $this->tipo_solicitud,
            'mensaje'        => $this->mensaje,
            'estado'         => $this->estado,
            'fecha'          => $this->fecha,
            'inmueble'       => $this->whenLoaded('inmueble', fn() => $this->inmueble ? [
                'id'     => $this->inmueble->id_inmueble,
                'titulo' => $this->inmueble->titulo,
                'ciudad' => $this->inmueble->ciudad,
                'valor'  => (float) $this->inmueble->valor,
            ] : null),
            'cliente'        => $this->whenLoaded('cliente', fn() => $this->cliente ? [
                'id'              => $this->cliente->id_cliente,
                'nombre_completo' => $this->cliente->nombre_completo,
                'correo'          => $this->cliente->correo,
                'celular'         => $this->cliente->celular,
            ] : null),
        ];
    }
}
