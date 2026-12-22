<h1>Organizaciones</h1>
<a href="{{ route('organizaciones.create') }}">Nueva organización</a>

@if(session('success')) <p>{{ session('success') }}</p> @endif
@if(session('error')) <p style="color:red">{{ session('error') }}</p> @endif

<table border="1" cellpadding="6">
  <thead>
    <tr><th>Nombre</th><th>CIF</th><th>Email</th><th>Teléfono</th><th>Dirección</th><th>Acciones</th></tr>
  </thead>
  <tbody>
  @foreach($organizaciones as $organizacion)
    <tr>
      <td><a href="{{ route('organizaciones.show', $organizacion) }}">{{ $organizacion->nombre }}</a></td>
      <td>{{ $organizacion->cif }}</td>
      <td>{{ $organizacion->email }}</td>
      <td>{{ $organizacion->telefono }}</td>
      <td>{{ $organizacion->direccion }}</td>
      <td>
        <a href="{{ route('organizaciones.edit', $organizacion) }}">Editar</a>
        <form action="{{ route('organizaciones.destroy', $organizacion) }}" method="POST" style="display:inline">
          @csrf
          @method('DELETE')
          <button type="submit" onclick="return confirm('¿Eliminar esta organización?')">Eliminar</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
