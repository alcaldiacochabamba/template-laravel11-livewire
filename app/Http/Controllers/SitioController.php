<?php

namespace App\Http\Controllers;

use App\Models\Sitio;
use Illuminate\Http\Request;

class SitioController extends Controller
{
    public function index()
    {
        $sitios = Sitio::all();
        return view('sitios.index', compact('sitios'));
    }

    public function create()
    {
        return view('sitios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|max:50',
        ]);

        Sitio::create($request->all());
        return redirect()->route('sitios.index')->with('success', 'Sitio creado correctamente');
    }

    public function edit(Sitio $sitio)
    {
        return view('sitios.edit', compact('sitio'));
    }

    public function editar(Request $request){
        $sitio = Sitio::find($request->sitio_id);
        return view('sitios.edit', compact('sitio'));
    }

    public function update(Request $request, Sitio $sitio)
    {
        $request->validate([
            'codigo' => 'required|max:50',
        ]);

        $sitio->update($request->all());
        return redirect()->route('sitios.index')->with('success', 'Sitio actualizado correctamente');
    }

    public function destroy(Sitio $sitio)
    {
        $sitio->delete();
        return redirect()->route('sitios.index')->with('success', 'Sitio eliminado correctamente');
    }
}
