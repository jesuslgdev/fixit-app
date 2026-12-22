<h1>Editar organización: {{ $organizacion->nombre }}</h1>

@if($errors->any())
  <ul>
    @foreach($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
@endif

<form action="{{ route('organizaciones.update', $organizacion) }}" method="POST">
  @csrf
  @method('PUT')
  <label>Nombre:</label> <input type="text" name="nombre" value="{{ old('nombre', $organizacion->nombre) }}" required><br>
  <label>CIF:</label> <input type="text" name="cif" value="{{ old('cif', $organizacion->cif) }}" required><br>
  <label>Email:</label> <input type="email" name="email" value="{{ old('email', $organizacion->email) }}"><br>
  <label>Teléfono:</label> <input type="text" name="telefono" value="{{ old('telefono', $organizacion->telefono) }}"><br>
   <label>Dirección:</label> <input type="text" name="direccion" value="{{ old('direccion', $organizacion->direccion) }}"><br>
  <button type="submit">Actualizar</button>
  <a href="{{ route('organizaciones.index') }}">Cancelar</a>
</form>
