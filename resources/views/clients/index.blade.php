<h1>Clients</h1>
<a href="{{ route('clients.create') }}">New client</a>

@if(session('success')) <p>{{ session('success') }}</p> @endif
@if(session('error')) <p style="color:red">{{ session('error') }}</p> @endif

<table border="1" cellpadding="6">
  <thead>
    <tr>
      <th>Nombre</th>
      <th>CIF</th>
      <th>Organización</th>
      <th>Email</th>
      <th>Teléfono</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
  @foreach($clients as $client)
    <tr>
      <td><a href="{{ route('clients.show', $client) }}">{{ $client->nombre }}</a></td>
      <td>{{ $client->cif }}</td>
      <td>{{ $client->organizacion->nombre }}</td>
      <td>{{ $client->email }}</td>
      <td>{{ $client->telefono }}</td>
      <td>
        <a href="{{ route('clients.edit', $client) }}">Editar</a>
        <form action="{{ route('clients.destroy', $client) }}" method="POST" style="display:inline">
          @csrf
          @method('DELETE')
          <button type="submit" onclick="return confirm('¿Eliminar este cliente?')">Eliminar</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>