<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Categoria;

class ProductoController extends Controller
{

    public function index(Request $request)
    {
        $buscar = $request->buscar;

        $productos = Producto::with('categoria')

                    ->when($buscar, function ($query, $buscar) {

                        return $query->where(
                            'nombre',
                            'like',
                            "%$buscar%"
                        );

                    })

                    ->get();

        return view('producto.index',
                    compact('productos'));
    }


    public function create(){
        $categorias = Categoria::all();
        return view('producto.create', compact('categorias'));
    }

    public function store(Request $request){
        Producto::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'stock' => $request->stock,
            'categoria_id' => $request->categoria_id
        ]);
            return redirect()
            ->route('productos.index')
            ->with('success','Producto registrado correctamente.');
    }


    public function show(string $id){
        $producto = Producto::with('categoria')->findOrFail($id);
        return view('producto.show', compact('producto'));
    }


    public function edit(string $id){
        $producto = Producto::findOrFail($id);
        $categorias = Categoria::all();

        return view('producto.edit',
                    compact('producto', 'categorias'));
    }

    public function update(Request $request, string $id){
        $producto = Producto::findOrFail($id);

        $producto->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'stock' => $request->stock,
            'categoria_id' => $request->categoria_id
        ]);

       return redirect()
        ->route('productos.index')
        ->with('success','Producto actualizado correctamente.');
    }

    public function confirmDelete(string $id){
        $producto = Producto::findOrFail($id);
        return view('producto.delete',
                compact('producto'));
    }

    public function destroy(string $id){
        $producto = Producto::findOrFail($id);

        $producto->delete();

        return redirect()
        ->route('productos.index')
        ->with('success','Producto eliminado correctamente.');
    }


}
