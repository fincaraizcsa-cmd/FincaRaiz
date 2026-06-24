<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClienteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id_cliente,
            'nombre_completo'  => $this->nombre_completo,
            'p_nombre'         => $this->p_nombre,
            's_nombre'         => $this->s_nombre,
            'p_apellido'       => $this->p_apellido,
            's_apellido'       => $this->s_apellido,
            'correo'           => $this->correo,
            'celular'          => $this->celular,
            'documento'        => $this->documento,
            'ciudad'           => $this->ciudad,
            'direccion'        => $this->direccion,
            'fecha_nacimiento' => $this->fecha_nacimiento,
            'tipo'             => $this->whenLoaded('tipo', fn() => $this->tipo?->nombre_tipo),
            'total_solicitudes'=> $this->whenLoaded('solicitudes', fn() => $this->solicitudes->count()),
            'fecha_registro'   => $this->fecha_registro,
        ];
    }
}
