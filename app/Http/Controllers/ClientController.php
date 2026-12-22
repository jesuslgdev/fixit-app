<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Organizacion;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::with('organizacion')->orderBy('nombre')->get();

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        $organizaciones = Organizacion::orderBy('nombre')->get();

        return view('clients.create', compact('organizaciones'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organizacion_id'  => 'required|exists:organizaciones,id',
            'nombre'           => 'required|string|max:200',
            'cif'              => 'required|string|max:20|unique:clients,cif',
            'email'            => 'required|email',
            'telefono'         => 'required|string|max:20',
            'direccion'        => 'required|string|max:255',
            'persona_contacto' => 'nullable|string|max:255',
            'notas'            => 'nullable|string',
        ]);

        Client::create($validated);

        return redirect()->route('clients.index')
            ->with('success', 'Cliente creado correctamente.');
    }

    public function show(Client $client)
    {
        $client->load('organizacion');

        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        $organizaciones = Organizacion::orderBy('nombre')->get();

        return view('clients.edit', compact('client', 'organizaciones'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'organizacion_id'  => 'required|exists:organizaciones,id',
            'nombre'           => 'required|string|max:200',
            'cif'              => 'required|string|max:20|unique:clients,cif,' . $client->id,
            'email'            => 'required|email',
            'telefono'         => 'required|string|max:20',
            'direccion'        => 'required|string|max:255',
            'persona_contacto' => 'nullable|string|max:255',
            'notas'            => 'nullable|string',
        ]);

        $client->update($validated);

        return redirect()->route('clients.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('clients.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }
}