@extends('layouts.app')
@section('content')
    <div class="container d-flex justify-content-center align-items-center py-4 animate__animated animate__flipInX">
        <form action="{{route('cotizacion.index')}}" class="d-flex justify-content-center align-items-center"  method="get">
            <strong class="text-white"> Desde </strong>
            <input type="datetime-local" name="busqueda" id="" class="col-4 mx-3 form-control" placeholder="Busca el pedido" required>
            <strong class="text-white"> Hasta </strong>
            <input type="datetime-local" name="busqueda2" id="" class="col-4 mx-3 form-control" placeholder="Busca el pedido" required>
            <button type="submit" class="btn btn-primary">Buscar</button>
        </form>
    </div>
    <div class="container">
        <h2 class="text-center text-white my-5">TUS COTIZACIONES</h2>

        <table class="table table-striped table-bordered table-hover">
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
                        <td class="{{$item->estado=='pendiente'? 'bg-danger':'bg-success'}}">{{$item->estado}}</td>
                        <td class="text-center text-white">
                            <a href="{{route('cotizacion.show',$item->cod_cotizacion)}}" class="btn btn-primary {{$item->estado=='pendiente'? 'disabled':''}}">
                                <!--visualizar-->
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{route('cotizacion.pdf',$item->cod_cotizacion)}}" class="btn btn-warning {{$item->estado=='pendiente'? 'disabled':''}}">
                                <!--imprimir-->
                                <i class="fas fa-print"></i>
                            </a>
                        </td>
                    </tr>  
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-white">No hay cotizaciones</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        

        <a href="{{route('cotizacion.create')}}" class="btn btn-primary">AGREGAR CONTIZACIÓN</a>
    </div>
@endsection