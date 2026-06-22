@extends('plantilla.master')

@section('contenido')

<h2>Detalle del Producto</h2>

<p>
    Nombre:
    {{ $producto->nombre }}
</p>

<p>
    Descripción:
    {{ $producto->descripcion }}
</p>

<p>
    Precio:
    {{ $producto->precio }}
</p>

<p>
    Stock:
    {{ $producto->stock }}
</p>

<p>
    Categoría:
    {{ $producto->categoria->nombre }}
</p>

<a href="{{ route('productos.index') }}">
    Volver
</a>

@endsection
