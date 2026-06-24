<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InmuebleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id_inmueble,
            'titulo'          => $this->titulo,
            'tipo'            => $this->whenLoaded('tipo', fn() => $this->tipo?->nombre_tipo),
            'negocio'         => $this->whenLoaded('negocio', fn() => $this->negocio?->nombre_tipo),
            'direccion'       => $this->direccion,
            'ciudad'          => $this->ciudad,
            'barrio'          => $this->barrio,
            'estrato'         => $this->estrato,
            'valor'           => (float) $this->valor,
            'administracion'  => (float) $this->administracion,
            'area'            => (float) $this->area,
            'habitaciones'    => $this->habitaciones,
            'banos'           => $this->banos,
            'garajes'         => $this->garajes,
            'antiguedad'      => $this->antiguedad,
            'descripcion'     => $this->descripcion,
            'estado'          => $this->estado,
            'estado_propiedad'=> $this->estado_propiedad,
            'destacado'       => (bool) $this->destacado,
            'visitas'         => $this->visitas,
            'latitud'         => $this->latitud ? (float) $this->latitud : null,
            'longitud'        => $this->longitud ? (float) $this->longitud : null,
            'video_url'       => $this->video_url,
            'imagen_principal'=> $this->imagen_principal,
            'imagenes'        => $this->whenLoaded('imagenes', fn() =>
                $this->imagenes->pluck('url_imagen')
            ),
            'asesor'          => $this->whenLoaded('asesor', fn() => $this->asesor ? [
                'id'      => $this->asesor->id_usuario,
                'usuario' => $this->asesor->usuario,
                'correo'  => $this->asesor->correo,
            ] : null),
            'fecha_publicacion' => $this->fecha_publicacion,
        ];
    }
}
