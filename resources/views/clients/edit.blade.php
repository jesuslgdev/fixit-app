<h1>Edit client: {{ $client->nombre }}</h1>

@if($errors->any())
  <ul>
    @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
@endif

<form action="{{ route('clients.update', $client) }}" method="POST">
  @csrf
  @method('PUT')
  <label>Organización:</label>
  <select name="organizacion_id" required>
    @foreach($organizaciones as $organizacion)
      <option value="{{ $organizacion->id }}"
        @selected(old('organizacion_id', $client->organizacion_id) == $organizacion->id)>
        {{ $organizacion->nombre }}
      </option>
    @endforeach
  </select><br>

  <label>Nombre:</label> <input type="text" name="nombre" value="{{ old('nombre', $client->nombre) }}" required><br>
  <label>CIF:</label> <input type="text" name="cif" value="{{ old('cif', $client->cif) }}" required><br>
  <label>Email:</label> <input type="email" name="email" value="{{ old('email', $client->email) }}" required><br>
  <label>Teléfono:</label> <input type="text" name="telefono" value="{{ old('telefono', $client->telefono) }}" required><br>
  <label>Dirección:</label> <input type="text" name="direccion" value="{{ old('direccion', $client->direccion) }}" required><br>
  <label>Persona de contacto:</label> <input type="text" name="persona_contacto" value="{{ old('persona_contacto', $client->persona_contacto) }}"><br>
  <label>Notas:</label> <textarea name="notas">{{ old('notas', $client->notas) }}</textarea><br>

  <button type="submit">Actualizar</button>
  <a href="{{ route('clients.index') }}">Cancelar</a>
</form>