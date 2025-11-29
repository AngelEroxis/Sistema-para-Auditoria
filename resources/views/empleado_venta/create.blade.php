@extends('layouts.app')
@section('content')
    <script src="https://code.jquery.com/jquery-3.6.0.slim.min.js" integrity="sha256-u7e5khyithlIdTpu22PHhENmPcRdFiHRjhAuHcs05RI=" crossorigin="anonymous"></script>
    <div class="container">

        <h3 class="py-4 text-center text-white">
            FORMULARIO DE VENTAS
        </h3>

        <form action="{{route('venta.store')}}" method="post">
        @csrf     
        <div class="form-group d-flex justify-content-center align-items-center">
            <div class="col-9">
                <label for="nombrecliente" class="text-white  animate__animated animate__bounceInUp">Nombre del cliente</label>
                <input type="text" id="nombrecliente" class="form-control animate__animated animate__bounceInUp" placeholder="Ingresa el nombre del cliente" name="nombre" required>
            </div>
            <div class="col-3">
                <label for="seleccion" class="text-white  animate__animated animate__bounceInUp">Forma de Cancelación</label>
                <!--Seleccion de Opciones de pago-->
                <select name="TipoCancelacion" id="seleccion" class="form-select animate__animated animate__bounceInUp">
                    <option value="Efectivo">Efectivo</option>
                    <option value="Deposito Bancario">Deposito Bancario</option>
                    <option value="Transaccion Bancaria">Transaccion Bancaria</option>
                    <option value="Paypal">Paypal</option>
                </select>
            </div>
        </div>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th class="text-center text-white">Descripcion</th>
                    <th class="text-center text-white">Cantidad</th>
                    <th class="text-center text-white">Precio Unitario</th>
                    <th class="text-center text-white">Descuento</th>
                    <th class="text-center text-white">Sub Total</th>
                </tr>
            </thead>
            <tbody id="cuerpo">
            
            </tbody>
        </table>

        <div class="d-flex my-3 h3 justify-content-center align-items-center text-white">
            <span>
                Total a cobrar: 
            </span>
            <span class="mx-3" id="SumaFinaliszacion">
                {{__(' 0.0')}}
            </span>
            <span>
                Bolivianos 
            </span>
        </div>

        <div class="d-flex my-3 h3 justify-content-center align-items-center text-white">
            <h5 class="mx-3">Número de filas:</h5>
            <button class="btn btn-danger" type="button" onclick="Disminuir()">-</button>
            <input type="text" class="form-control col-1 mx-1" name="NumerosFilas" id="NumerosFilas" value="0" readonly>
            <button class="btn btn-success" type="button" onclick="Agregar()">+</button>
        </div>
        
        <div class="container">
            <a href="{{route('venta.index')}}" class="btn btn-success"> <- Volver atras</a>
            <button type="submit" class="btn btn-primary m-3">
                <i class="fa fa-save"></i> Guardar Cotizacion</button>
            </button>
        </div>
        </form>
        
        <script>
            $(document).ready(()=>{
               // alert("Bienvenido al formulario de ventas");
                Agregar();
            });
            let numerosfilas=document.getElementById("NumerosFilas");
            function Agregar(){
                numerosfilas.value = parseInt(numerosfilas.value)+1;
                let fila=`
                    <tr id='${numerosfilas.value}' class='animate__animated animate__bounceInUp'>
                        <td>
                            <input type='text' class='form-control' name='Descripcion${numerosfilas.value}' id='' required>                    
                        </td>
                        <td>
                            <input type='number' onkeyup='SumaFinal()' onchange='SumaFinal()' min=0 class='form-control' value=0 name='Cantidad${numerosfilas.value}' id='Cantidad${numerosfilas.value}' required pattern="[0-9]+"> 
                        </td>
                        <td>
                            <input type='number' onkeyup='SumaFinal()' onchange='SumaFinal()' min=0 class='form-control' value=0 step=0.01 name='PrecioUnitario${numerosfilas.value}' id='PrecioUnitario${numerosfilas.value}' required pattern="[0-9]+"> 
                        </td>
                        <td>
                            <input type='number' onkeyup='SumaFinal()' onchange='SumaFinal()' min=0 class='form-control' value=0 step=0.01 name='Descuento${numerosfilas.value}' id='Descuento${numerosfilas.value}' required pattern="[0-9]+"> 
                        </td>
                        <td>
                            <input type='number' onkeyup='SumaFinal()' onchange='SumaFinal()' min=0 class='form-control' value=0 step=0.01 name='SubTotal${numerosfilas.value}' id='SubTotal${numerosfilas.value}' disabled required pattern="[0-9]+"> 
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

            function SumaFinal(){
                let Fila_suma=document.getElementById("NumerosFilas").value;
                let Suma_ad=0;
                for(let i=1;i<= parseInt(Fila_suma);i++){
                    $(`#SubTotal${i}`).val((parseFloat($(`#Cantidad${i}`).val())*parseFloat($(`#PrecioUnitario${i}`).val())-parseFloat($(`#Descuento${i}`).val())).toFixed(2));
                    Suma_ad+=parseFloat($(`#SubTotal${i}`).val());
                }
                $('#SumaFinaliszacion').text(Suma_ad);
            }
        </script>
    </div>
@endsection