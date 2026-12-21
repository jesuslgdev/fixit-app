<h1>Crear organización</h1>

@if($errors->any())
  <ul>
    @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
@endif

<form action="{{ route('organizaciones.store') }}" method="POST">
  @csrf
  <label>Nombre:</label> <input type="text" name="nombre" value="{{ old('nombre') }}" required><br>
  <label>CIF:</label> <input type="text" name="cif" value="{{ old('cif') }}" required><br>
  <label>Email:</label> <input type="email" required name="email" value="{{ old('email') }}"><br>
  <label>Teléfono:</label> <input type="text" name="telefono" value="{{ old('telefono') }}"><br>
  <label>Dirección:</label> <input type="text" name="direccion" value="{{ old('direccion') }}"><br>
  <button type="submit">Guardar</button>
  <a href="{{ route('organizaciones.index') }}">Cancelar</a>
</form>
