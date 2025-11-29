@extends('layouts.app')
@section('content')
    <div class="container animate__animated animate__bounceInUp">
        <div class="py-4">
            <h3 class="text-center text-white">
                Cliente a quien se vendió: {{$venta_coleccion[0]->nombres}}
            </h3>
        </div>
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th class="text-center text-white">DESCRIPCION</th>
                        <th class="text-center text-white">CANTIDAD</th>
                        <th class="text-center text-white">PRECIO UNITARIO</th>
                        <th class="text-center text-white">DESCUENTO</th>
                        <th class="text-center text-white">SUBTOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $suma=0;
                    @endphp

                    @foreach ($venta_coleccion as $item)
                        @php
                            $suma+=$item->subtotal;
                        @endphp
                        <tr>
                            <td class="text-center text-white">{{$item->descripcion}}</td>
                            <td class="text-center text-white" id="cantidad{{$item->id}}">
                                {{$item->cantidad}}
                            </td>
                            <td class="text-center text-white">
                                {{$item->precio_unitario}}
                            </td>
                            <td class="text-center text-white">
                                {{$item->descuento}}
                            </td>
                            <td class="text-center text-white">
                                {{$item->subtotal}}
                            </td>
                        </tr>
                    @endforeach
                        <tr>
                            <td colspan="5" class="text-center text-white" style="text-align:right;">
                                <h3>
                                    {{__('Total de esta venta:')}} <span id="total"> <strong>{{$suma}}.-</strong> {{__('Bolivianos')}}</span>
                                </h3>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" class="text-center text-white" style="text-align:right;">
                                <h3>
                                    {{__('Forma de pago: ')}}{{$venta_coleccion[0]->forma_pago}}
                                </h3>
                            </td>
                        </tr>
                </tbody>
            </table>
            <div class="container">
                <a href="{{route('venta.index')}}" class="btn btn-success"> <- Volver atras</a>
            </div>
        </div>
    </div>
    <script>
        function Sumar(id){
            let subtotal=0;
            let cantidad=document.getElementById(`cantidad${id.id}`).innerText;
            let precio_unitario=document.getElementById(`${id.id}`).value;
            subtotal=parseFloat(cantidad) * parseFloat(precio_unitario);
            document.getElementById("subtotal"+id.id).value= subtotal.toFixed(2);
            let final=0;
            for(let i={{$id_min}};i<={{$id_max}};i++){
                final+=parseFloat(document.getElementById("subtotal"+i).value);
            }
            document.getElementById("total").innerText=final;
        }
    </script>
@endsection