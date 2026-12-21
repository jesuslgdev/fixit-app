<h1>{{ $organizacion->nombre }}</h1>
<p><strong>CIF:</strong> {{ $organizacion->cif }}</p>
<p><strong>Email:</strong> {{ $organizacion->email }}</p>
<p><strong>Teléfono:</strong> {{ $organizacion->telefono }}</p>
<p><strong>Dirección:</strong> {{ $organizacion->direccion }}</p>
<p><strong>Creada:</strong> {{ $organizacion->created_at->format('d/m/Y') }}</p>
<a href="{{ route('organizaciones.edit', $organizacion) }}">Editar</a>
<a href="{{ route('organizaciones.index') }}">Volver</a>
