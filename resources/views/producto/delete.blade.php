@extends('plantilla.master')

@section('contenido')

<h2>Eliminar Producto</h2>

<p>

¿Está seguro de eliminar el producto:

<strong>

{{ $producto->nombre }}

</strong>

?

</p>


<form action="{{ route('productos.destroy',$producto->id) }}"
      method="POST">

    @csrf
    @method('DELETE')

    <button type="submit">

        Sí, eliminar

    </button>

</form>


<a href="{{ route('productos.index') }}">

Cancelar

</a>

@endsection
