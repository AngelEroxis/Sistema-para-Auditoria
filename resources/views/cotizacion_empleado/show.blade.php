@extends('layouts.app')
@section('content')
    <div class="container pt-5 animate__animated animate__bounceInUp">
        <form action="{{route('cotizacion.update',$cotizacion)}}" method="post">
        @csrf
        @method('PUT')
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th class="text-white text-center">DESCRIPCION</th>
                        <th class="text-white text-center">CANTIDAD</th>
                        <th class="text-white text-center">PRECIO UNITARIO</th>
                        <th class="text-white text-center">SUBTOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $suma=0;
                    @endphp

                    @foreach ($cotizacion_coleccion as $item)
                        @php
                            $suma+=$item->subtotal;
                        @endphp
                        <tr>
                            <td class="text-white text-center">{{$item->descripcion}}</td>
                            <td class="text-white text-center" id="cantidad{{$item->id}}">
                                {{$item->cantidad}}
                            </td>
                            <td class="text-white text-center">
                                <input type="number" min="0" onchange="Sumar(this)" onkeyup="Sumar(this)" name="precio_unitario{{$item->id}}" value="{{$item->precio_unitario==null? 0: $item->precio_unitario}}" id="{{$item->id}}" step="0.01"  class="form-control" required pattern="[0-9]+">
                            </td>
                            <td class="text-white text-center">
                                <input type="number" min="0" name="subtotal{{$item->id}}" value="{{$item->subtotal==null? 0: $item->subtotal}}" id="subtotal{{$item->id}}" class="form-control" disabled>
                            </td>
                        </tr>
                    @endforeach
                        <tr>
                            <td colspan="4" class="text-white text-center h3" style="text-align:right;">{{__('Total a cobrar:')}} <span id="total">{{$suma}} Bs.-</span></td>
                        </tr>
                </tbody>
            </table>
            <div class="container">
                <a href="{{route('cotizacion.index')}}" class="btn btn-success"> <- Volver atras</a>
                <button type="submit" class="btn btn-primary">GUARDAR DATOS</button>
            </div>
        </form>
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