<h1>{{ $client->nombre }}</h1>
<p><strong>Organización:</strong>
  <a href="{{ route('organizaciones.show', $client->organizacion) }}">{{ $client->organizacion->nombre }}</a></p>
<p><strong>CIF:</strong> {{ $client->cif }}</p>
<p><strong>Email:</strong> {{ $client->email }}</p>
<p><strong>Teléfono:</strong> {{ $client->telefono }}</p>
<p><strong>Dirección:</strong> {{ $client->direccion }}</p>
<p><strong>Persona de contacto:</strong> {{ $client->persona_contacto ?? '—' }}</p>
<p><strong>Notas:</strong> {{ $client->notas ?? '—' }}</p>
<a href="{{ route('clients.edit', $client) }}">Editar</a>
<a href="{{ route('clients.index') }}">Volver</a>