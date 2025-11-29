@extends('layouts.app')
@section('content')
    <div class="container pt-4">
        <div class="">
            @role('administrador')
                <h2 class="text-white animate__animated animate__bounceInDown">
                    TODOS LOS PEDIDOS REALIZADOS
                </h2>
            @endrole
            @role('empleado')
                <h2 class="text-white animate__animated animate__bounceInDown">
                    PEDIDOS QUE TU DEBES REVISAR
                </h2>
            @endrole

            @if($todo_agrupado->count() >0)
                <h4 class="text-white pt-4 pb-2 animate__animated animate__bounceInDown">Busca el pedido por código</h4>
                <form action="{{route('pedidos.index')}}" method="get" class="d-flex justify-content-center align-items-center container pb-4 animate__animated animate__flipInX">
                    <input type="text" name="buscador" class="form-control col-9" id="">
                    <input type="submit" class="btn btn-primary col-1 mx-2" value="buscador">
                </form>
            @endif
        </div>
        <table class="table table-bordered mt-4 animate__animated animate__flipInY">
            <thead>
                <tr>
                    <th class="text-center text-white">TABLA DE PEDIDOS</th>
                    <th class="text-center text-white">ESTADO</th>
                    <th class="text-center text-white">VISUALIZAR</th>
                </tr>
            </thead>
            <tbody>
                @forelse($todo_agrupado as $item)
                    <tr>
                        <td class="text-white text-center">{{__('CODIGO DE PEDIDO: ')}} <strong class="text-primary">{{$item->numero_pedido}}</strong> en fecha {{$item->created_at}}</td>
                        @if($item->estado=='Pendiente' || $item->estado=='Rechazado')
                            <td class="text-bg-danger p-3 rounded text-center">{{$item->estado}}</td>
                        @else
                            <td class="text-bg-success p-3 rounded text-center">{{$item->estado}}</td>
                        @endif
                        <td class="text-center"> <a href="{{route('pedidos.show',$item->numero_pedido)}}" class="btn btn-primary"><i class="fas fa-eye"></i></a> </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-white">No hay pedidos registrados</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection