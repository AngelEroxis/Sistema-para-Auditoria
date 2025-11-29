@extends('layouts.app')
@section('content')
    
    <div class="container d-flex justify-content-center align-items-center py-5 animate__animated animate__flipInX">
        <h3 class="text-white mx-4">
            BUSQUEDA DE VENTAS:
        </h3>
        <form action="{{route('venta.index')}}" class="d-flex justify-content-center align-items-center" method="get">
            <strong class="text-white"> Desde </strong>
            <input type="datetime-local" name="busqueda" id="" class="col-4 mx-3 form-control" placeholder="Busca el pedido" required>
            <strong class="text-white"> Hasta </strong>
            <input type="datetime-local" name="busqueda2" id="" class="col-4 mx-3 form-control" placeholder="Busca el pedido" required>
            <button type="submit" class="btn btn-primary">Buscar</button>
        </form>
    </div>
    @role('administrador')
    <div class="container my-3 d-flex justify-content-evenly align-items-center">
        <div class="col-4 info-box bg-gradient-warning">
            <span class="info-box-icon"><i class="fas fa-store"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Cantidad de Ventas</span>
              <span class="info-box-number">{{count($todo)}}</span>
            </div>
        </div>
        <div class="col-4 info-box bg-success">
            <span class="info-box-icon"><i class="fas fa-coins"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Ingresos de la Imrpenta Rivadavia</span>
              <span class="info-box-number">{{$total}} Bs.-</span>
            </div>
        </div>
    </div>
    @endrole
    <div class="container animate__animated animate__bounceInUp">
        <h3 class="text-white py-3">
            @role('empleado')
                TUS VENTAS REALIZADAS
                <a href="{{route('venta.create')}}" class="mx-4 btn btn-success">AÑADIR VENTA</a>
            @endrole

            @role('administrador')
                VENTAS REALIZADAS POR LOS EMPLEADOS
            @endrole
        </h3>

        <table class="table mt-3 table-bordered table-hover">
            <thead>
                <tr>
                    <th class="text-white text-center">Descripcion</th>
                    <th class="text-white text-center">Visualización</th>
                </tr>
            </thead>
            <tbody>

                @forelse ($todo as $item)
                    
                    <tr>
                        <td class="text-white">Venta realizada a: {{$item->nombres}} | Codigo de Venta: {{$item->cod_venta}} | Realizado en: {{$item->created_at}}</td>
                        <td class="d-flex justify-content-center align-items-center">
                            <a href="{{route('venta.show',$item->cod_venta)}}" class="btn btn-primary">
                                <!--visualizar-->
                                <i class="fas fa-eye"></i>   
                            </a>
                            <a href="{{route('venta.pdf',$item->cod_venta)}}" class="btn btn-warning mx-2">
                                <!--imprimir-->
                                <i class="fas fa-print"></i>
                            </a>
                            @role('administrador')
                                <form action="{{route('venta.destroy',$item->cod_venta)}}" method="post">
                                @csrf
                                @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endrole
                        </td>
                    </tr>  
                @empty
                    <tr>
                        <td class="text-white text-center" colspan="2">No hay ventas realizadas</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection