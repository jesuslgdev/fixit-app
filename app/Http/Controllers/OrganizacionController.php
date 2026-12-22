<?php

namespace App\Http\Controllers;

use App\Models\Organizacion;
use Illuminate\Http\Request;

class OrganizacionController extends Controller
{
    public function index()
    {
        $organizaciones = Organizacion::orderBy('nombre')->get();

        return view('organizaciones.index', compact('organizaciones'));
    }

    public function create()
    {
        return view('organizaciones.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'    => 'required|string|max:150|unique:organizaciones,nombre',
            'cif'       => 'required|string|max:9|unique:organizaciones,cif',
            'email'     => 'required|email',
            'telefono'  => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:200',
        ]);

        Organizacion::create($validated);

        return redirect()->route('organizaciones.index')
            ->with('success', 'Organización creada correctamente.');
    }

    public function show(Organizacion $organizacion)
    {
        return view('organizaciones.show', compact('organizacion'));
    }

    public function edit(Organizacion $organizacion)
    {
        return view('organizaciones.edit', compact('organizacion'));
    }

    public function update(Request $request, Organizacion $organizacion)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:150|unique:organizaciones,nombre,' . $organizacion->id,
            'cif'    => 'required|string|max:9|unique:organizaciones,cif,' . $organizacion->id,
            'email'     => 'required|email',
            'telefono'  => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:200',
        ]);

        $organizacion->update($validated);

        return redirect()->route('organizaciones.index')
            ->with('success', 'Organización actualizada correctamente.');
    }

    public function destroy(Organizacion $organizacion)
    {
        $organizacion->delete();

        return redirect()->route('organizaciones.index')
            ->with('success', 'Organización eliminada correctamente.');
    }
}
