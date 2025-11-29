<?php

namespace App\Http\Controllers;

use App\Models\Cotizacion;
use COM;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use League\CommonMark\Extension\CommonMark\Node\Inline\Code;
use PDF;

class CotizacionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (Auth::user()->hasRole('cliente')) {
            if(isset($request->busqueda))
            {
                $todo=Cotizacion::where('id_cliente',auth()->user()->id)
                                ->where('created_at',$request->busqueda)
                                ->get();
                $todo_agrupado=Cotizacion::select('cod_cotizacion','created_at','estado')
                            ->where('id_cliente',auth()->user()->id)
                            ->whereBetween('created_at',[$request->busqueda,$request->busqueda2])
                            ->groupBy('cod_cotizacion','created_at','estado')
                            ->orderBy('created_at','desc')
                            ->get();
                return view('cotizacion_cliente.index',compact('todo','todo_agrupado'));
            }
            else{
                $todo=Cotizacion::where('id_cliente',auth()->user()->id)->get();
                $todo_agrupado=Cotizacion::select('cod_cotizacion','created_at','estado')
                            ->where('id_cliente',auth()->user()->id)
                            ->groupBy('cod_cotizacion','created_at','estado')
                            ->orderBy('created_at','desc')
                            ->get();
                return view('cotizacion_cliente.index',compact('todo','todo_agrupado'));
            }
        }
        else{
            if (Auth::user()->hasRole('empleado')) {
                if(isset($request->busqueda))
                {
                    $todo=Cotizacion::where('created_at',$request->busqueda)
                                    ->get();
                    $todo_agrupado=Cotizacion::select('cod_cotizacion','created_at','estado')
                                ->whereBetween('created_at',[$request->busqueda,$request->busqueda2])
                                ->groupBy('cod_cotizacion','created_at','estado')
                                ->orderBy('created_at','desc')
                                ->get();
                    return view('cotizacion_empleado.index',compact('todo','todo_agrupado'));
                }
                else{
                    $todo=Cotizacion::all();
                    $todo_agrupado=Cotizacion::select('cod_cotizacion','created_at','estado')
                                ->groupBy('cod_cotizacion','created_at','estado')
                                ->orderBy('created_at','desc')
                                ->get();
                    return view('cotizacion_empleado.index',compact('todo','todo_agrupado'));
                }
            }
            else{
                if (Auth::user()->hasRole('administrador')) {
                    if(isset($request->busqueda))
                    {
                        $todo=Cotizacion::where('created_at',$request->busqueda)
                                        ->get();
                        $todo_agrupado=Cotizacion::select('cod_cotizacion','created_at','estado')
                                    ->whereBetween('created_at',[$request->busqueda,$request->busqueda2])
                                    ->groupBy('cod_cotizacion','created_at','estado')
                                    ->orderBy('created_at','desc')
                                    ->get();
                        return view('cotizacion_empleado.index',compact('todo','todo_agrupado'));
                    }
                    else{
                        $todo=Cotizacion::all();
                        $todo_agrupado=Cotizacion::select('cod_cotizacion','created_at','estado')
                                    ->groupBy('cod_cotizacion','created_at','estado')
                                    ->orderBy('created_at','desc')
                                    ->get();
                        return view('cotizacion_empleado.index',compact('todo','todo_agrupado'));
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
        return view('cotizacion_cliente.create');;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $añadir_numero=1;
        $contar_pedido=Cotizacion::count('id');
        if($contar_pedido>0)
        {
            $añadir_numero=Cotizacion::max('cod_cotizacion') ;
        }
        for($i=1; $i<=$request->NumerosFilas; $i++)
        {
            Cotizacion::create([
                'id_cliente'=> auth()->user()->id,
                'cod_cotizacion'=>$añadir_numero+1,
                'descripcion'=>$request['Descripcion'.$i],
                'cantidad'=> $request['Cantidad'.$i]
            ]);
        }
        return redirect()->route('cotizacion.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Cotizacion  $cotizacion
     * @return \Illuminate\Http\Response
     */
    public function show($cotizacion)
    {
        if (Auth::user()->hasRole('cliente')) {
            $cotizacion_coleccion=Cotizacion::where('cod_cotizacion',$cotizacion)->get();
            return view('cotizacion_cliente.show',compact('cotizacion_coleccion'));
        }
        else{
            if (Auth::user()->hasRole('empleado')) {
                $cotizacion_coleccion=Cotizacion::where('cod_cotizacion',$cotizacion)->get();
                $id_max=$cotizacion_coleccion->max('id');
                $id_min=$cotizacion_coleccion->min('id');
                return view('cotizacion_empleado.show',compact('cotizacion_coleccion','cotizacion','id_max','id_min'));
            }
            else{
                $cotizacion_coleccion=Cotizacion::where('cod_cotizacion',$cotizacion)->get();
                $id_max=$cotizacion_coleccion->max('id');
                $id_min=$cotizacion_coleccion->min('id');
                return view('cotizacion_empleado.show',compact('cotizacion_coleccion','cotizacion','id_max','id_min'));
            }
        }
    }

    public function pdf($cotizacion){
        $cotizacion_coleccion=Cotizacion::where('cod_cotizacion',$cotizacion)->get();
        $pdf=PDF::loadView('cotizacion_cliente.pdf',['cotizacion_coleccion'=>$cotizacion_coleccion]);
        //$pdf->loadHTML();
        return $pdf->stream();
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Cotizacion  $cotizacion
     * @return \Illuminate\Http\Response
     */
    public function edit(Cotizacion $cotizacion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Cotizacion  $cotizacion
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $cotizacion)
    {
        $cotizar=Cotizacion::where('cod_cotizacion',$cotizacion)->get();
        $id_max=$cotizar->max('id');
        $id_min=$cotizar->min('id');
        
        for($i=$id_min;$i<=$id_max;$i++){
            $cotizar=Cotizacion::find($i);
            $cotizar->precio_unitario=$request['precio_unitario'.$i];
            $cotizar->subtotal=$cotizar->cantidad*$request['precio_unitario'.$i];
            $cotizar->estado='atendido';
            $cotizar->save();
        }
        return redirect()->route('cotizacion.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Cotizacion  $cotizacion
     * @return \Illuminate\Http\Response
     */
    public function destroy(Cotizacion $cotizacion)
    {
        //
    }
}
