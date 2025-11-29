@extends('layouts.app')
@section('content')
    <br>
    <div class="alert alert-primary animate__animated animate__fadeIn" role="alert">
        <strong>Por favor verifica y ajusta bien tu presupuesto antes de hacer el pedido no existiran reembolsos</strong> 
        <a href="{{route('productos.index')}}" class="btn btn-primary mx-4" style="text-decoration: none"> <-- VOLVER A PEDIDOS</a>
    </div>
    <form action="{{route('pedidos.store')}}" method="POST" class=" my-4 container animate__animated animate__fadeInUp">
        @csrf

        <table class="my-4 table table-hover table-bordered">
            <thead class="">
                <tr>
                    <th class="text-center text-white">Descripcion</th>
                    <th class="text-center text-white">Imagen</th>
                    <th class="text-center text-white">Precio</th>
                    <th class="text-center text-white">Descuento</th>
                    <th class="text-center text-white">Cantidad</th>
                    <th class="text-center text-white">Subtotal</th>
                </tr>
                </thead>
                <tbody>
                    @forelse ($carrito as $item)
                    <tr>
                        <td class="text-center text-white">
                            {{$item->producto->Descripcion_Producto}}
                        </td>
                        <td><img src="{{$item->producto->Imagen_Producto}}" style="width: 5rem" alt=""></td>    
                        <td class="text-center text-white" id="PrecioCarritoCompras{{$item->id}}">{{$item->producto->Precio_Producto}}</td>
                        <td class="text-center text-white" id="DescuentoCarritoCompras{{$item->id}}">{{$item->producto->Oferta_Producto}}</td>
                        <td class="text-center text-white">
                            <input type="number" id="{{$item->id}}" class="form-control" onchange="CambioDeNumeroSuma(this)" onkeyup="CambioDeNumeroSuma(this)" name="numero{{$item->id}}" min="0" value="{{ /*valor anterior*/ 0 }}" required pattern="[0-9]+">
                        </td>
                        <td class="text-center text-white SubMenuActualizar{{$item->id}}">
                            0
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td>No hay productos en el carrito</td>
                    </tr>
                    @endforelse
                </tbody>
        </table>
        <div class="container d-flex justify-content-around align-items-center">
            <input type="text" class="form-control" readonly value="El monto a cobrar es 0 Bs.-" name="" id="MONTOFINAL">
            <button type="submit" class="btn btn-success mx-2">CREAR PEDIDO</button>
        </div>
        <input type="hidden" name="CarritoMaximo" id="CarritoMaximo" value="{{$carrito_id_max}}">
        <input type="hidden" name="CarritoMinimo" id="CarritoMinimo" value="{{$carrito_id_min}}">
    </form>
    <script>
        function CambioDeNumeroSuma(e){
            let minimo=document.getElementById('CarritoMinimo').value;
            let maximo=document.getElementById('CarritoMaximo').value;
            let Precio=document.getElementById('PrecioCarritoCompras'+e.id).innerHTML;
            let Descuento=document.getElementById('DescuentoCarritoCompras'+e.id).innerHTML;
            let Cantidad=document.getElementById(e.id).value;
            let Subtotal= (parseFloat(Precio)-(parseFloat(Precio)*parseFloat(Descuento)))*parseFloat(Cantidad);
            let SubMenuActualizar=document.getElementsByClassName('SubMenuActualizar'+e.id);
            //redondeo a 2 decimales
            SubMenuActualizar[0].innerHTML=Subtotal.toFixed(2);
            let MontoFinal=0;
            for(let i=minimo;i<=maximo;i++){
                let SubMenuActualizar_r=document.getElementsByClassName('SubMenuActualizar'+i);
                MontoFinal+=parseFloat(SubMenuActualizar_r[0].innerHTML);
            }
            document.getElementById('MONTOFINAL').value=MontoFinal+' Bs.-';
        }
    </script>
@endsection