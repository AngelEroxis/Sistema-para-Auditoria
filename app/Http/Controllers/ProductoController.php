<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;
use App\Models\Carrito;
use Illuminate\Support\Facades\Auth;
use Laravel\Ui\Presets\React;


class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        //role: admin
        if (Auth::user()->hasRole('administrador')) {
            $productos = Producto::where('Descripcion_Producto', 'like', '%'.$request->buscar.'%')->get();
            $categorias = Categoria::all();
            return view('producto_administrador.index', compact('productos', 'categorias'));
        } else {
            if(Auth::user()->hasRole('cliente')){
                $productos = Producto::where('Descripcion_Producto', 'like', '%'.$request->buscar.'%')->get();
                $categorias = Categoria::all();
                $carrito=Carrito::where('id_cliente',Auth::user()->id)->get();
                $carrito_id_max=Carrito::where('id_cliente',Auth::user()->id)->max('id');
                $carrito_id_min=Carrito::where('id_cliente',Auth::user()->id)->min('id');
                return view('producto_cliente.index', compact('productos', 'categorias','carrito','carrito_id_max','carrito_id_min'));
            }
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        Producto::create([
            'Cod_Producto' => $request->codprod,
            'Descripcion_Producto' => $request->desprod,
            'Imagen_Producto' => $request->imgprod,
            'Precio_Producto' => $request->precprod,
            'Oferta_Producto' => $request->descuento,
            'Categoria_Producto' => $request->categoria,
        ]);
        return redirect()->route('productos.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Producto  $producto
     * @return \Illuminate\Http\Response
     */
    public function show(Producto $producto)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Producto  $producto
     * @return \Illuminate\Http\Response
     */
    public function edit(Producto $producto)
    {
        $categorias=Categoria::all();
        return view('producto_administrador.edit', compact('producto','categorias'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Producto  $producto
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Producto $producto)
    {
        $producto->update([
            'Cod_Producto' => $request->codigo,
            'Descripcion_Producto' => $request->descripcion,
            'Imagen_Producto' => $request->imagen,
            'Precio_Producto' => $request->precio,
            'Oferta_Producto' => $request->descuento,
            'Categoria_Producto' => $request->categoria_id,
        ]);
        return redirect()->route('productos.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Producto  $producto
     * @return \Illuminate\Http\Response
     */
    public function destroy($producto)
    {
        $prod=Producto::find($producto);
        $prod->delete();
        return redirect()->route('productos.index');
    }
}
