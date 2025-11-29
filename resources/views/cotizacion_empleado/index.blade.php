@extends('layouts.app')
@section('content')
    @if($todo_agrupado->count()>0)
        <div class="container d-flex justify-content-center align-items-center py-4 animate__animated animate__flipInX">
            <form action="{{route('cotizacion.index')}}" class="d-flex justify-content-center align-items-center" method="get">
                <strong class="text-white"> Desde </strong>
                <input type="datetime-local" name="busqueda" id="" class="col-4 mx-3 form-control" placeholder="Busca el pedido" required>
                <strong class="text-white"> Hasta </strong>
                <input type="datetime-local" name="busqueda2" id="" class="col-4 mx-3 form-control" placeholder="Busca el pedido" required>
                <button type="submit" class="btn btn-primary">Buscar</button>
            </form>
        </div> 
    @endif
    <div class="container  animate__animated animate__bounceInUp">
        @role('empleado')
            <h3 class="text-white py-3">TUS COTIZACIONES</h3>
        @endrole
        @role('administrador')
            <h3 class="text-white py-3">COTIZACIONES REALIZADAS Y PENDIENTES</h3>
        @endrole

        <table class="table mt-3 table-bordered table-hover">
            <thead>
                <tr>
                    <th class="text-center text-white">Descripcion</th>
                    <th class="text-center text-white">Estado</th>
                    <th class="text-center text-white">Visualización</th>
                </tr>
            </thead>
            <tbody>

                @forelse ($todo_agrupado as $item)
                    
                    <tr>
                        <td class="text-center text-white">Codigo de cotizacion: {{$item->cod_cotizacion}}, realizado en fecha: {{$item->created_at}}</td>
                        <td class=" text-center text-white {{$item->estado=='pendiente'? 'bg-danger':'bg-success'}}">{{$item->estado}}</td>
                        <td class="text-center text-white">
                            @role('empleado')
                                <a href="{{route('cotizacion.show',$item->cod_cotizacion)}}" class="btn btn-primary">
                                    <!--visualizar-->
                                    <i class="fas fa-check"></i>   
                                </a>
                                <a href="{{route('cotizacion.pdf',$item->cod_cotizacion)}}" class="btn btn-warning">
                                    <!--imprimir-->
                                    <i class="fas fa-print"></i>
                                </a>
                            @endrole
                            @role('administrador')
                                <a href="{{route('cotizacion.pdf',$item->cod_cotizacion)}}" class="btn btn-primary">
                                    <!--imprimir-->
                                    <i class="fas fa-eye"></i>
                                </a>
                            @endrole
                        </td>
                    </tr>  
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-white">No hay cotizaciones</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection