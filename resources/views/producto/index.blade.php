@extends('plantilla.master')

@section('contenido')

<h2>Lista de Productos</h2>

<a href="{{ route('productos.create') }}">
    Nuevo Producto
</a>

<br><br>

<form action="{{ route('productos.index') }}" method="GET">

    <input type="text"
           name="buscar"
           placeholder="Buscar producto"
           value="{{ request('buscar') }}">

    <button type="submit">
        Buscar
    </button>

</form>

<br>

<br>

<table border="1">

    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Descripción</th>
        <th>Precio</th>
        <th>Stock</th>
        <th>Categoría</th>
        <th>Acciones</th>
    </tr>

    @foreach($productos as $producto)

    <tr>

        <td>{{ $producto->id }}</td>

        <td>{{ $producto->nombre }}</td>

        <td>{{ $producto->descripcion }}</td>

        <td>{{ $producto->precio }}</td>

        <td>{{ $producto->stock }}</td>

        <td>{{ $producto->categoria->nombre }}</td>

        <td>

            <a href="{{ route('productos.show',$producto->id) }}">
                Ver
            </a>

            |

            <a href="{{ route('productos.edit',$producto->id) }}">
                Editar
            </a>

            |

           <a href="{{ route('productos.delete',$producto->id) }}">
                Eliminar
            </a>

        </td>

    </tr>

    @endforeach

</table>

@endsection
