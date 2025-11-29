@extends('layouts.app')
@section('content')
    <div class="container">
        @role('cliente')
            <h3 class="text-white text-center py-2">IMPRENTA RIVADAVIA PIENSA EN TÍ</h3>
            <h3 class="text-white text-center py-2">INGRESA A LA REUNION VIRTUAL RESOLVEREMOS TUS DUDAS</h3>
        @endrole
        @role('empleado')
            <h3 class="text-white py-3 text-center">POR FAVOR INGRESE A LA REUNION VIRTUAL PARA ATENDER A LOS CLIENTES</h3>
        @endrole
        @role('administrador')
            <h3 class="text-white py-3 text-center">POR FAVOR INGRESE A LA REUNION VIRTUAL PARA ATENDER A LOS CLIENTES</h3>
            {{--BOTON CREAR OTRA REUNION--}}
            <div class="d-flex justify-content-center mb-4">
                <a href="{{route('reunion.create')}}" class="btn btn-primary">Generar nueva reunion</a>
            </div>

        @endrole
        {!!$reunion_url[0]->reunion!!}
    </div>
    
@endsection