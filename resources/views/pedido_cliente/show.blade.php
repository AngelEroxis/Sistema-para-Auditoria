@extends('layouts.app')
@section('content')
    <div class="container pt-5">
        <h3 class="text-center text-white py-4">
            CODIGO DE PEDIDO {{$pedidos[0]->numero_pedido}}
        </h3>
    </div>
    <div class="container py-6">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th class="text-center text-white">DESCRIPCION DE PRODUCTOS</th>
                    <th class="text-center text-white">IMAGEN</th>
                    <th class="text-center text-white">PRECIO DE PRODUCTO</th>
                    <th class="text-center text-white">OFERTA DE PRODUCTO</th>
                    <th class="text-center text-white">CANTIDAD</th>
                    <th class="text-center text-white">SUB TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pedidos as $pedido)
                <tr>
                    <td class="text-center text-white">{{ $pedido->ProductosUsuario->Descripcion_Producto }}</td>
                    <td class="text-center text-white"><img src="{{$pedido->ProductosUsuario->Imagen_Producto}}" width="50rem" alt="" style="border-radius: 15px"></td>
                    <td class="text-center text-white">{{ $pedido->ProductosUsuario->Precio_Producto }}</td>
                    <td class="text-center text-white">{{ $pedido->ProductosUsuario->Oferta_Producto }}</td>
                    <td class="text-center text-white">{{ $pedido->cantidad }}</td>
                    <td class="text-center text-white">{{ $pedido->cantidad*($pedido->ProductosUsuario->Precio_Producto-($pedido->ProductosUsuario->Precio_Producto*$pedido->ProductosUsuario->Oferta_Producto))}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <br>
        <div class="container">
            <h3 class="text-center text-white">TOTAL A CANCELAR DE ESTE PEDIDO: {{$suma_de_pedido}} Bs.-</h3>
        </div>
        <div>
            @if($pedidos[0]->estado=='Aprobado')
                <div class="container d-flex my-5">
                    <h3 class="text-center text-white">
                        Enviar comprobante a: 
                    </h3>
                    <a href="https://wa.me/+59169613728" class="btn btn-success mx-4">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                </div>
                <div class="container d-flex my-5">
                    <h3 class="text-center text-white mx-4">
                        Pagar por Paypal: 
                    </h3>
                    <div>
                        <script src="https://www.paypal.com/sdk/js?client-id=ARPh4ko-G_znGGN5CJZRgAz1OnzACzrJ-Kfm2zIHBQ2M4zEoorDSzNADeP6fNkceKvO3KTR34O1IiAHJ&currency=USD"></script>
                <!-- Set up a container element for the button -->
                        <div id="paypal-button-container"></div>
                        <script>
                            paypal.Buttons({
                                createOrder:function(data, actions){
                                    return actions.order.create({
                                        purchase_units:[{
                                            amount:{
                                                value: {{$dolares}}
                                            }
                                        }]
                                    });
                                },
                                
                                onApprove:function(data, actions){
                                    actions.order.capture().then(function(){
                                        alert('SE REALIZO LA CANCELACION DEL PEDIDO CON ÉXITO');
                                    });
                                },
                                onCancel:function(data){
                                    alert('EL PAGO SE CANCELO');
                                }
                            }).render('#paypal-button-container');
                        </script>
                    </div>
                </div>
            @else
                <h3 class="text-center text-white my-5">El pedido aun no esta aprobado, por favor espere mientras es aceptado en la Reunion Virtual </h3>
                {!!$reunion_url[0]->reunion!!}
            @endif
        </div>
    </div>
    
@endsection