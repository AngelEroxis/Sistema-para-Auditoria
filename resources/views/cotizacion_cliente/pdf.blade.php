<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>COTIZACION</title>
    <link rel="stylesheet" type="text/css" href="{{public_path('css/app.css')}}">
    <style>
        *{
            font-family: Arial, Helvetica, sans-serif;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center">
        <img src="{{asset('image/logo.png')}}" style="width: 8rem" alt="">
        <h6 class="d-flex" style="font-size: 10px">
            <span>Dir.: Calle Fortunalo Gumiel #20</span><br>
            <span>Cel.: 68392417</span><br>
            <span>Potosí - Bolivia</span>
        </h6>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 class="text-center my-5">
                    FORMULARIO DE COTIZACIÓN
                </h2>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h5 style="font-size: 16px">
                    Cliente: {{$cotizacion_coleccion[0]->Cliente->name}}
                </h5>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h5 style="font-size: 16px">
                    Fecha y hora de registro de reporte: {{$cotizacion_coleccion[0]->created_at}}
                </h5>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h5 style="font-size: 16px">
                    Fecha y hora de impresion de reporte: {{now('America/Caracas')}}
                </h5>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
            </div>
        </div>
    </div>
    <div class="container mt-4">
        <table class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th class="text-center">Descripcion</th>
                    <th class="text-center">Cantidad</th>
                    <th class="text-center">Precio Unitario</th>
                    <th class="text-center">Sub Total</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $suma=0;
                @endphp
                @foreach ($cotizacion_coleccion as $item)
                <tr>
                    <td class="text-center">{{$item->descripcion}}</td>
                    <td class="text-center">{{$item->cantidad}}</td>
                    <td class="text-center">{{$item->precio_unitario}}</td>
                    <td class="text-center">{{$item->subtotal}}</td>
                </tr>
                @php
                 $suma+=$item->subtotal;   
                @endphp
                @endforeach
                <tr>
                    <td colspan="4" class="text-center h4">Total: {{$suma}}Bs.-</td>
                </tr>
            </tbody>
        </table>
    </div>
    <br>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h6 class="text-center mt-5">
                    -------------------------------------------
                </h6>
            </div>
            <div class="col-md-12">
                <h6 class="text-center">
                    Martin Fuertes Becerra
                </h6>
            </div>
            <div class="col-md-12">
                <h6 class="text-center">
                    PROPIETARIO
                </h6>
            </div>
        </div>
    </div>

</body>
</html>