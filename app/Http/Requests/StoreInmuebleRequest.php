<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInmuebleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return session('user.rol') === 'Administrador';
    }

    public function rules(): array
    {
        return [
            'titulo'            => 'required|max:150',
            'id_tipo_inmueble'  => 'required|integer|exists:tipo_inmueble,id_tipo_inmueble',
            'id_tipo_negocio'   => 'required|integer|exists:tipo_negocio,id_tipo_negocio',
            'direccion'         => 'nullable|max:150',
            'ciudad'            => 'nullable|max:100',
            'barrio'            => 'nullable|max:100',
            'estrato'           => 'nullable|integer|min:1|max:6',
            'valor'             => 'required|numeric|min:0',
            'administracion'    => 'nullable|numeric|min:0',
            'area'              => 'nullable|numeric|min:0',
            'habitaciones'      => 'nullable|integer|min:0',
            'banos'             => 'nullable|integer|min:0',
            'garajes'           => 'nullable|integer|min:0',
            'antiguedad'        => 'nullable|integer|min:0',
            'descripcion'       => 'nullable|string|max:5000',
            'latitud'           => 'nullable|numeric|between:-90,90',
            'longitud'          => 'nullable|numeric|between:-180,180',
            'estado'            => 'required|in:disponible,vendido,arrendado,reservado,pausado',
            'id_asesor'         => 'nullable|integer|exists:usuarios,id_usuario',
            'video_url'         => 'nullable|url|max:255',
            'imagenes.*'        => 'mimes:jpg,jpeg,png,webp|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'valor.required'           => 'El valor del inmueble es obligatorio.',
            'id_tipo_inmueble.required' => 'Selecciona el tipo de inmueble.',
            'id_tipo_negocio.required'  => 'Selecciona el tipo de negocio.',
            'imagenes.*.mimes'         => 'Solo se permiten imágenes JPG, PNG o WebP.',
            'imagenes.*.max'           => 'Cada imagen no puede superar 5 MB.',
            'estrato.between'          => 'El estrato debe estar entre 1 y 6.',
        ];
    }
}
