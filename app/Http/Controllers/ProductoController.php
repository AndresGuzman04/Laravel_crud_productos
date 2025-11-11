<?php

namespace App\Http\Controllers;

use App\Models\producto;
use App\Models\Categoria;
use App\Http\Requests\StoreproductoRequest;
use App\Http\Requests\UpdateproductoRequest;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $productos = Producto::with('categoria')->get(); // Carga la categoría relacionada
        return view('producto.index', compact('productos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $categorias = Categoria::all();
        return view('producto.create', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreproductoRequest $request)
    {
        //
        $request->validate([
            'nombre' => 'required|max:100',
            'descripcion' => 'required|max:255',
            'idCategoria' => 'required|exists:categorias,id', // Valida que la categoría exista
        ]);

        Producto::create($request->all());

        return redirect()->route('productos.index')
                         ->with('success', 'Producto creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(producto $producto)
    {
        //
        return view('producto.show', compact('producto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(producto $producto)
    {
        //
        $categorias = Categoria::all();
        return view('producto.edit', compact('producto', 'categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateproductoRequest $request, producto $producto)
    {
        //
        $request->validate([
            'nombre' => 'required|max:100',
            'descripcion' => 'required|max:255',
            'idCategoria' => 'required|exists:categorias,id',
        ]);

        $producto->update($request->all());

        return redirect()->route('productos.index')
                         ->with('success', 'Producto actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(producto $producto)
    {
        //
        $producto->delete();
        return redirect()->route('producto.index')
                         ->with('success', 'Producto eliminado correctamente.');
    }
}
