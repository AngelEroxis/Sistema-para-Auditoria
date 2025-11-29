<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Carrito;
use App\Models\Reunion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PedidoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (Auth::user()->hasRole('cliente')) {
            $todo=Pedido::where('id_cliente',auth()->user()->id)->get();
            $todo_agrupado=Pedido::select('numero_pedido','created_at','estado')
                            ->where('id_cliente',auth()->user()->id)
                            ->groupBy('numero_pedido','created_at','estado')
                            ->orderBy('created_at','desc')
                            ->get();
            return view('pedido_cliente.index',compact('todo','todo_agrupado'));
        }
        else{
            if (Auth::user()->hasRole('empleado')) {
                if($request->buscador == ''){
                    $todo_agrupado=Pedido::select('numero_pedido','created_at','estado')
                    ->groupBy('numero_pedido','created_at','estado')
                    ->orderBy('created_at','desc')
                    ->get();
                    return view('pedido_empleado.index',compact('todo_agrupado','request'));
                }
                else{
                    $todo_agrupado=Pedido::select('numero_pedido','created_at','estado')
                                ->where('numero_pedido', $request->buscador)
                                ->groupBy('numero_pedido','created_at','estado')
                                ->orderBy('created_at','desc')
                                ->get();
                    return view('pedido_empleado.index',compact('todo_agrupado','request'));
                }
            }
            else{
                if (Auth::user()->hasRole('administrador')) {
                    if($request->buscador == ''){
                        $todo_agrupado=Pedido::select('numero_pedido','created_at','estado')
                        ->groupBy('numero_pedido','created_at','estado')
                        ->orderBy('created_at','desc')
                        ->get();
                        return view('pedido_empleado.index',compact('todo_agrupado','request'));
                    }
                    else{
                        $todo_agrupado=Pedido::select('numero_pedido','created_at','estado')
                                    ->where('numero_pedido', $request->buscador)
                                    ->groupBy('numero_pedido','created_at','estado')
                                    ->orderBy('created_at','desc')
                                    ->get();
                        return view('pedido_empleado.index',compact('todo_agrupado','request'));
                    }
                }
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
        $carrito = Carrito::where('id_cliente', auth()->user()->id)->get();
        $carrito_id_max=Carrito::where('id_cliente',Auth::user()->id)->max('id');
        $carrito_id_min=Carrito::where('id_cliente',Auth::user()->id)->min('id');
        return view('pedido_cliente.create', compact('carrito','carrito_id_max','carrito_id_min'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $valor_maximo = $request->CarritoMaximo;
        $valor_minimo = $request->CarritoMinimo;
        $carritos = Carrito::where('id_cliente', auth()->user()->id)->get();
        $numero_pedido=Pedido::count('numero_pedido');
        if($numero_pedido==0 || $numero_pedido==null){
            $numero_pedido=1;
        }else{
            $numero_pedido=$numero_pedido+1;
        }
        //insertar pedido
        foreach ($carritos as $carrito) {    
            Pedido::create([
                'id_cliente' => auth()->user()->id,
                'id_producto' => $carrito->id_producto,
                'cantidad' => $request['numero'.$valor_minimo],
                'estado' => 'Pendiente',
                'observaciones' => null,
                'numero_pedido' => $numero_pedido,
            ]);
            $valor_minimo++;
        }
        Carrito::where('id_cliente', auth()->user()->id)->delete();

        return redirect()->route('productos.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Pedido  $pedido
     * @return \Illuminate\Http\Response
     */
    public function show($pedido)
    {
        if (Auth::user()->hasRole('cliente')) {
            $pedidos=Pedido::where('id_cliente', auth()->user()->id)
                            ->where('numero_pedido', $pedido)->get();
                            $reunion_url=Reunion::all();
                            $suma_de_pedido=0;
                            foreach($pedidos as $pedido){
                                $suma_de_pedido+= (($pedido->ProductosUsuario->Precio_Producto-($pedido->ProductosUsuario->Precio_Producto*$pedido->ProductosUsuario->Oferta_Producto))*$pedido->cantidad);
                            }
                            $dolares= round(($suma_de_pedido/6.84),2);
                            return view('pedido_cliente.show',compact('pedidos','suma_de_pedido','reunion_url','dolares'));
        }
        else{
            if (Auth::user()->hasRole('empleado')) {
                $pedidos=Pedido::where('numero_pedido', $pedido)->get();
                            $suma_de_pedido=0;
                            foreach($pedidos as $pedido){
                                $suma_de_pedido+= (($pedido->ProductosUsuario->Precio_Producto-($pedido->ProductosUsuario->Precio_Producto*$pedido->ProductosUsuario->Oferta_Producto))*$pedido->cantidad);
                            }
                            return view('pedido_empleado.show',compact('pedidos','suma_de_pedido'));
            }
            else{
                if (Auth::user()->hasRole('administrador')) {
                    $pedidos=Pedido::where('numero_pedido', $pedido)->get();
                            $suma_de_pedido=0;
                            foreach($pedidos as $pedido){
                                $suma_de_pedido+= (($pedido->ProductosUsuario->Precio_Producto-($pedido->ProductosUsuario->Precio_Producto*$pedido->ProductosUsuario->Oferta_Producto))*$pedido->cantidad);
                            }
                            return view('pedido_empleado.show',compact('pedidos','suma_de_pedido'));
                }
            }
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Pedido  $pedido
     * @return \Illuminate\Http\Response
     */
    public function edit(Pedido $pedido)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Pedido  $pedido
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Pedido $pedido)
    {
        $pedidos=Pedido::where('numero_pedido',$pedido->numero_pedido)->get();
        $pedidos->toQuery()->update(['estado' => $request->CodPedido=='Aprobado'?'Aprobado':'Rechazado']);
        return redirect()->route('pedidos.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Pedido  $pedido
     * @return \Illuminate\Http\Response
     */
    public function destroy(Pedido $pedido)
    {
        //
    }
}
