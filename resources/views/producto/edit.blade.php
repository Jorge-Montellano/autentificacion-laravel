@extends('plantilla.master')


@section('contenido')

<h2>Editar Producto</h2>

<form action="{{ route('productos.update',$producto->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    Nombre:

    <input type="text"
           name="nombre"
           value="{{ $producto->nombre }}">

    <br><br>

    Descripción:

    <input type="text"
           name="descripcion"
           value="{{ $producto->descripcion }}">

    <br><br>

    Precio:

    <input type="number"
           step="0.01"
           name="precio"
           value="{{ $producto->precio }}">

    <br><br>

    Stock:

    <input type="number"
           name="stock"
           value="{{ $producto->stock }}">

    <br><br>

    Categoría:

    <select name="categoria_id">

        @foreach($categorias as $categoria)

            <option value="{{ $categoria->id }}"
                {{ $producto->categoria_id==$categoria->id ? 'selected' : '' }}>

                {{ $categoria->nombre }}

            </option>

        @endforeach

    </select>

    <br><br>

    <button type="submit">
        Actualizar
    </button>

</form>

@endsection
