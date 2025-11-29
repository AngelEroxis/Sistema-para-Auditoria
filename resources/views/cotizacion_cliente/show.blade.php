@extends('layouts.app')
@section('content')
    <div class="container pt-5 animate__animated animate__bounceInUp">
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
                        <td class="text-white text-center">{{$item->cantidad}}</td>
                        <td class="text-white text-center">{{$item->precio_unitario==null ? '0.0' : $item->precio_unitario}}</td>
                        <td class="text-white text-center">{{$item->subtotal===null ? '0.0' : $item->subtotal}}</td>
                    </tr>
                @endforeach
                    <tr>
                        <td colspan="4" class="text-white text-center h3" style="text-align:right;">{{__('Total : ')}} {{$suma}}Bs.-</td>
                    </tr>
            </tbody>
        </table>
        <a href="{{route('cotizacion.index')}}" class="btn btn-success"> <- Volver atras</a>
    </div>
    <script>
    </script>
@endsection