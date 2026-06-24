<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInmuebleRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Inmueble;
use App\Models\ImagenInmueble;
use App\Models\TipoInmueble;
use App\Models\TipoNegocio;
use App\Models\User;

class PropertyController extends Controller
{
    public function index()
    {
        $inmuebles = Inmueble::with('imagenes','tipo','negocio')->orderByDesc('id_inmueble')->paginate(15);
        return view('admin.properties.index', compact('inmuebles'));
    }

    public function create()
    {
        return view('admin.properties.form', [
            'inmueble' => new Inmueble(),
            'tipos' => TipoInmueble::all(),
            'negocios' => TipoNegocio::all(),
            'asesores' => User::where('id_tipo_usuario', 2)->get(),
        ]);
    }

    public function store(StoreInmuebleRequest $r)
    {
        $inmueble = Inmueble::create($r->validated());
        $this->saveImages($r, $inmueble);
        return redirect()->route('admin.propiedades.index')->with('success','Propiedad creada');
    }

    public function edit($id)
    {
        return view('admin.properties.form', [
            'inmueble' => Inmueble::with('imagenes')->findOrFail($id),
            'tipos' => TipoInmueble::all(),
            'negocios' => TipoNegocio::all(),
            'asesores' => User::where('id_tipo_usuario', 2)->get(),
        ]);
    }

    public function update(StoreInmuebleRequest $r, $id)
    {
        $inmueble = Inmueble::findOrFail($id);
        $inmueble->update($r->validated());
        $this->saveImages($r, $inmueble);
        return redirect()->route('admin.propiedades.index')->with('success','Propiedad actualizada');
    }

    public function destroy($id)
    {
        Inmueble::findOrFail($id)->delete();
        return back()->with('success','Propiedad eliminada');
    }

    private function saveImages(Request $r, Inmueble $inmueble): void
    {
        if ($r->hasFile('imagenes')) {
            $r->validate([
                'imagenes.*' => 'mimes:jpg,jpeg,png,webp|max:5120',
            ]);
            foreach ($r->file('imagenes') as $file) {
                $path = $file->store('inmuebles', 'public');
                ImagenInmueble::create([
                    'id_inmueble' => $inmueble->id_inmueble,
                    'url_imagen'  => '/storage/' . $path,
                ]);
            }
        }
        if ($r->filled('imagenes_url')) {
            foreach (explode("\n", $r->imagenes_url) as $url) {
                $url = trim($url);
                if ($url) {
                    ImagenInmueble::create([
                        'id_inmueble' => $inmueble->id_inmueble,
                        'url_imagen'  => $url,
                    ]);
                }
            }
        }
    }
}
