@extends('layouts.app')
@section('content')
<div class="container pt-5">
    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th class="text-white text-center">TABLA DE PEDIDOS</th>
                <th class="text-white text-center">ESTADO</th>
                <th class="text-white text-center">VISUALIZAR</th>
            </tr>
        </thead>
        <tbody>
            @forelse($todo_agrupado as $item)
                <tr>
                    <td class="text-white text-center">{{__('CODIGO DE PEDIDO: ')}} <strong class="text-primary">{{$item->numero_pedido}}</strong> en fecha {{$item->created_at}}</td>
                    @if($item->estado=='Pendiente' || $item->estado=='Rechazado')
                        <td class="text-bg-danger text-center p-3 rounded">{{$item->estado}}</td>
                    @else
                        <td class="text-bg-success text-center p-3 rounded">{{$item->estado}}</td>
                    @endif
                    <td class="text-center"> <a href="{{route('pedidos.show',$item->numero_pedido)}}" class="btn btn-primary"><i class="fas fa-eye"></i></a> </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-white">No hay pedidos</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>    
@endsection