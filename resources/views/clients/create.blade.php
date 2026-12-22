<h1>Create client</h1>

@if($errors->any())
  <ul>
    @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
@endif

<form action="{{ route('clients.store') }}" method="POST">
  @csrf
  <label>Organización:</label>
  <select name="organizacion_id" required>
    <option value="">— Selecciona —</option>
    @foreach($organizaciones as $organizacion)
      <option value="{{ $organizacion->id }}" @selected(old('organizacion_id') == $organizacion->id)>
        {{ $organizacion->nombre }}
      </option>
    @endforeach
  </select><br>

  <label>Nombre:</label> <input type="text" name="nombre" value="{{ old('nombre') }}" required><br>
  <label>CIF:</label> <input type="text" name="cif" value="{{ old('cif') }}" required><br>
  <label>Email:</label> <input type="email" name="email" value="{{ old('email') }}" required><br>
  <label>Teléfono:</label> <input type="text" name="telefono" value="{{ old('telefono') }}" required><br>
  <label>Dirección:</label> <input type="text" name="direccion" value="{{ old('direccion') }}" required><br>
  <label>Persona de contacto:</label> <input type="text" name="persona_contacto" value="{{ old('persona_contacto') }}"><br>
  <label>Notas:</label> <textarea name="notas">{{ old('notas') }}</textarea><br>

  <button type="submit">Guardar</button>
  <a href="{{ route('clients.index') }}">Cancelar</a>
</form>