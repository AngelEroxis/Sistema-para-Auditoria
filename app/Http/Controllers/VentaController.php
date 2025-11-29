<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;

class VentaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (Auth::user()->hasRole('empleado')) {
            if(isset($request->busqueda))
            {
                $todo=Venta::select('nombres','cod_venta','created_at')
                            ->where('id_user',Auth::user()->id)
                            ->whereBetween('created_at',[$request->busqueda,$request->busqueda2])
                            ->groupBy('nombres','cod_venta','created_at')
                            ->orderBy('created_at','desc')
                            ->get();
                return view('empleado_venta.index',compact('todo'));
            }
            else{
                $todo=Venta::select('nombres','cod_venta','created_at')
                            ->where('id_user',Auth::user()->id)
                            ->groupBy('nombres','cod_venta','created_at')
                            ->orderBy('created_at','desc')
                            ->get();
                return view('empleado_venta.index',compact('todo'));
            }
        }
        else{
            if (Auth::user()->hasRole('administrador')) {
                if(isset($request->busqueda))
                {
                    $todo=Venta::select('nombres','cod_venta','created_at')
                                ->whereBetween('created_at',[$request->busqueda,$request->busqueda2])
                                ->groupBy('nombres','cod_venta','created_at')
                                ->orderBy('created_at','desc')
                                ->get();
                    $total=Venta::select('subtotal')
                                ->whereBetween('created_at',[$request->busqueda,$request->busqueda2])
                                ->sum('subtotal');
                    return view('empleado_venta.index',compact('todo','total'));
                }
                else{
                    $todo=Venta::select('nombres','cod_venta','created_at')
                                ->groupBy('nombres','cod_venta','created_at')
                                ->orderBy('created_at','desc')
                                ->get();
                    $total=Venta::select('subtotal')
                                ->sum('subtotal');
                    return view('empleado_venta.index',compact('todo','total'));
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
        return view('empleado_venta.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $num_pedido=0;
        $contar=Venta::count();
        if($contar==0) {
            $num_pedido=1;
        }else{
            $contar=Venta::all();
            $num_pedido=$contar->max('cod_venta');
            $num_pedido+=1;
        }
        for($i=1;$i<=$request->NumerosFilas;$i++){
            Venta::create([
                'id_user'=>auth()->user()->id,
                'cod_venta' => $num_pedido,
                'nombres'=>$request['nombre'],
                'descripcion'=>$request['Descripcion'.$i],
                'precio_unitario'=>$request['PrecioUnitario'.$i],
                'cantidad'=>$request['Cantidad'.$i],
                'descuento'=>$request['Descuento'.$i],
                'subtotal'=>($request['Cantidad'.$i]*$request['PrecioUnitario'.$i]-$request['Descuento'.$i]),
                'forma_pago'=>$request['TipoCancelacion'],
            ]);
        }
        
        return redirect()->route('venta.index');
    }

    public function pdf($recibo){
        $recibo_coleccion=Venta::where('cod_venta',$recibo)->get();
        $pdf=PDF::loadView('empleado_venta.pdf',['recibo_coleccion'=>$recibo_coleccion]);
        //$pdf->loadHTML();
        return $pdf->stream();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Venta  $venta
     * @return \Illuminate\Http\Response
     */
    public function show($venta)
    {
        $venta_coleccion=Venta::where('cod_venta',$venta)->get();
        $id_max=$venta_coleccion->max('id');
        $id_min=$venta_coleccion->min('id');
        return view('empleado_venta.show',compact('venta_coleccion','venta','id_max','id_min'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Venta  $venta
     * @return \Illuminate\Http\Response
     */
    public function edit(Venta $venta)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Venta  $venta
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Venta $venta)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Venta  $venta
     * @return \Illuminate\Http\Response
     */
    public function destroy($venta)
    {
        $venta=Venta::where('cod_venta',$venta);
        $venta->delete();
        return redirect()->back();
    }
}
