@extends('layouts.app')
@section('content')
    <div class="container pt-5 pb-2 animate__animated animate__flipInX">
        <h3 class="text-white">
            CODIGO DE PEDIDO: #{{$pedidos[0]->numero_pedido}}
        </h3>
    </div>
    <div class="container animate__animated animate__bounceInUp">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th class="text-white text-center">DESCRIPCION DE PRODUCTOS</th>
                    <th class="text-white text-center">IMAGEN</th>
                    <th class="text-white text-center">PRECIO DE PRODUCTO</th>
                    <th class="text-white text-center">OFERTA DE PRODUCTO</th>
                    <th class="text-white text-center">CANTIDAD</th>
                    <th class="text-white text-center">SUB TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pedidos as $pedido)
                <tr>
                    <td class="text-white text-center">{{ $pedido->ProductosUsuario->Descripcion_Producto }}</td>
                    <td class="text-white text-center"><img src="{{$pedido->ProductosUsuario->Imagen_Producto}}" width="70rem" alt="" style="border-radius:30%;"></td>
                    <td class="text-white text-center">{{ $pedido->ProductosUsuario->Precio_Producto }}</td>
                    <td class="text-white text-center">{{ $pedido->ProductosUsuario->Oferta_Producto }}</td>
                    <td class="text-white text-center">{{ $pedido->cantidad }}</td>
                    <td class="text-white text-center">{{ $pedido->cantidad*($pedido->ProductosUsuario->Precio_Producto-($pedido->ProductosUsuario->Precio_Producto*$pedido->ProductosUsuario->Oferta_Producto))}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <br>
        <div class="container">
            <h3 class="text-center text-white">TOTAL A CANCELAR DE ESTE PEDIDO: {{$suma_de_pedido}}</h3><br>
            <div class="container d-flex justify-content-center ">
                <form action="{{route('pedidos.update',$pedidos[0]->numero_pedido)}}" method="post" class="mx-2">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="CodPedido" value="Aprobado">
                    <button type="submit" class="btn btn-success">APROBAR PEDIDO</button>
                </form>
                <form action="{{route('pedidos.update',$pedidos[0]->numero_pedido)}}" method="post" class="mx-2">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="CodPedido" value="Rechazado">
                    <button type="submit" class="btn btn-danger">RECHAZAR PEDIDO</button>
                </form>
            </div>
        </div>

    </div>
    
@endsection