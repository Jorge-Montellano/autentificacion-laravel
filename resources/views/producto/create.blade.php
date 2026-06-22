@extends('plantilla.master')

@section('contenido')

<h2>Nuevo Producto</h2>

<form action="{{ route('productos.store') }}"
      method="POST">

    @csrf

    Nombre:

    <input type="text"
           name="nombre">

    <br><br>

    Descripción:

    <input type="text"
           name="descripcion">

    <br><br>

    Precio:

    <input type="number"
           step="0.01"
           name="precio">

    <br><br>

    Stock:

    <input type="number"
           name="stock">

    <br><br>

    Categoría:

    <select name="categoria_id">

        @foreach($categorias as $categoria)

            <option value="{{ $categoria->id }}">
                {{ $categoria->nombre }}
            </option>

        @endforeach

    </select>

    <br><br>

    <button type="submit">
        Guardar
    </button>

</form>

@endsection
