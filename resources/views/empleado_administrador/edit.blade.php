@extends('layouts.app')
@section('content')
    <div class="container animate__animated animate__zoomIn pt-4">
        <form class="container" action="{{route('empleado.update',$Usuario)}}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="name" class="text-white">Nombre Completo</label>
            <input type="text" class="form-control animate__animated animate__fadeInRight" id="name" name="name" placeholder="Nombre Completo" value="{{old('name') ?? $Usuario->name}}">
            <span>
                @error('name')
                    <strong class="text-danger">{{ __('EL NOMBRE DEL EMPLEADO ES NECESARIO') }}</strong>
                @enderror
            </span>
        </div>
        <div class="form-group">
            <label for="email" class="text-white">Correo Electronico</label>
            <input type="email" class="form-control animate__animated animate__fadeInRight" id="email" name="email" placeholder="Correo Electronico" value="{{old('email') ?? $Usuario->email}}">
            <span>
                @error('email')
                    <strong class="text-danger">{{ __('EL CORREO ELECTRONICO DEL EMPLEADO ES NECESARIO O YA EXISTE') }}</strong>
                @enderror
            </span>
        </div>
        <div class="form-group">
            <label for="password" class="text-white">Contraseña</label>
            <input type="password" class="form-control animate__animated animate__fadeInRight" id="password" name="password" placeholder="Contraseña">
            <span>
                @error('password')
                    <strong class="text-danger">{{ __('LA CONTRASEÑA ES NECSARIA') }}</strong>
                @enderror
            </span>
        </div>
        <div class="form-group">
            <label for="password_confirmation" class="text-white">Confirmar Contraseña</label>
            <input type="password" class="form-control animate__animated animate__fadeInRight" id="password_confirmation" name="password_confirmation" placeholder="Confirmar Contraseña">
            <span>
                @error('password_confirmation')
                    <strong class="text-danger">{{ __('LA CONFIRMACION DE LA CONTRASEÑA ES NECESARIA O ESTA MAL INGRESADA') }}</strong>
                @enderror
            </span>
        </div>
        <button type="submit" class="btn btn-primary">Registrar</button>
        </form>
    </div>
@endsection