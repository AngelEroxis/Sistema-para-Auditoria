@extends('layouts.app')
@section('content')
    <script src="https://code.jquery.com/jquery-3.6.0.slim.min.js" integrity="sha256-u7e5khyithlIdTpu22PHhENmPcRdFiHRjhAuHcs05RI=" crossorigin="anonymous"></script>
    <div class="container">
        <h3 class="py-4 text-center text-white">
            FORMULARIO DE COTIZACIONES
        </h3>
        <form action="{{route('cotizacion.store')}}" method="post">
        @csrf
        
        <table class="table table-bordered table-hover animate__animated animate__bounceInUp">
            <thead>
                <tr>
                    <th class="text-center text-white">Descripcion</th>
                    <th class="text-center text-white">Cantidad</th>
                </tr>
            </thead>
            <tbody id="cuerpo">

            </tbody>
        </table>

        <div class="d-flex my-3 h3 justify-content-center align-items-center text-white">
            <h5 class="mx-3">Número de filas:</h5>
            <button class="btn btn-danger" type="button" onclick="Disminuir()">-</button>
            <input type="text" class="form-control col-1 mx-1" name="NumerosFilas" id="NumerosFilas" value="0" readonly>
            <button class="btn btn-success" type="button" onclick="Agregar()">+</button>
        </div>
        
        <div class="container">
            <button type="submit" class="btn btn-primary mx-2">
                <i class="fa fa-save mx-2"></i> Guardar Cotizacion</button>
            </button>
        </div>
        </form>

        <script>
            let numerosfilas=document.getElementById("NumerosFilas");
            function Agregar(){
                numerosfilas.value = parseInt(numerosfilas.value)+1;
                let fila=`
                    <tr id='${numerosfilas.value}' class='animate__animated animate__bounceInUp'>
                        <td>
                            <input type='text' class='form-control' name='Descripcion${numerosfilas.value}' id='' required>                    
                        </td>
                        <td>
                            <input type='number' class='form-control' name='Cantidad${numerosfilas.value}' id='' min=0 value=0 required pattern="[0-9]+"> 
                        </td>
                    </tr>
                `;
                $('#cuerpo').append(fila);
            }

            function Disminuir(){
                if(parseInt(numerosfilas.value)>=1){
                    $(`#${numerosfilas.value}`).remove();
                    numerosfilas.value = parseInt(numerosfilas.value)-1;
                }
            }
        </script>

    </div>
@endsection