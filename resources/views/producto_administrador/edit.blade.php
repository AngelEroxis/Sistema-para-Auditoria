@extends('layouts.app')
@section('content')
    <div class="container mb-4 animate__animated animate__zoomIn" style="opacity: 0.8">
        <div class="row justify-content-center">
            <div class="col-md-8 mt-4 ">
                <div class="card bg-gradient-primary">
                    <div class="card-header">Editar Producto</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('productos.update', $producto) }}">
                            @csrf
                            @method('PUT')
                            <div class="form-group row">
                                <label for="codigo" class="col-md-4 col-form-label text-md-right">{{ __('Codigo del Producto') }}</label>
                                <div class="col-md-6">
                                    <input id="codigo" type="text" class="form-control{{ $errors->has('codigo') ? ' is-invalid' : '' }}" name="codigo" value="{{ $producto->Cod_Producto }}" required autofocus>
                                    @if ($errors->has('codigo'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('codigo') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="descripcion" class="col-md-4 col-form-label text-md-right">{{ __('Descripcion') }}</label>
                                <div class="col-md-6">
                                    <input id="descripcion" type="text" class="form-control{{ $errors->has('descripcion') ? ' is-invalid' : '' }}" name="descripcion" value="{{ $producto->Descripcion_Producto}}" required autofocus>
                                    @if ($errors->has('descripcion'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('descripcion') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="precio" class="col-md-4 col-form-label text-md-right">{{ __('Precio') }}</label>
                                <div class="col-md-6">
                                    <input id="precio" type="text" class="form-control{{ $errors->has('precio') ? ' is-invalid' : '' }}" name="precio" value="{{ $producto->Precio_Producto }}" required autofocus>
                                    @if ($errors->has('precio'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('precio') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="descuento" class="col-md-4 col-form-label text-md-right">Descuento del Producto</label>
                                <div class="col-md-6">
                                    <select class="form-select" name="descuento" >
                                        <option value="0" {{ $producto->Oferta_Producto == 0.00 ? 'selected' : '' }}>0%</option>
                                        <option value="0.1" {{ $producto->Oferta_Producto == 0.10 ? 'selected' : '' }}>10%</option>
                                        <option value="0.2" {{ $producto->Oferta_Producto == 0.20 ? 'selected' : '' }}>20%</option>
                                        <option value="0.3" {{ $producto->Oferta_Producto == 0.30 ? 'selected' : '' }}>30%</option>
                                        <option value="0.4" {{ $producto->Oferta_Producto == 0.40 ? 'selected' : '' }}>40%</option>
                                        <option value="0.5" {{ $producto->Oferta_Producto == 0.50 ? 'selected' : '' }}>50%</option>
                                        <option value="0.6" {{ $producto->Oferta_Producto == 0.60 ? 'selected' : '' }}>60%</option>
                                        <option value="0.7" {{ $producto->Oferta_Producto == 0.70 ? 'selected' : '' }}>70%</option>
                                        <option value="0.8" {{ $producto->Oferta_Producto == 0.80 ? 'selected' : '' }}>80%</option>
                                        <option value="0.9" {{ $producto->Oferta_Producto == 0.90 ? 'selected' : '' }}>90%</option>
                                        <option value="1" {{ $producto->Oferta_Producto == 1 ? 'selected' : '' }}>100%</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="categoria_id" class="col-md-4 col-form-label text-md-right">{{ __('Categoria') }}</label>
                                <div class="col-md-6">
                                    <select name="categoria_id" id="categoria_id" class="form-control{{ $errors->has('categoria_id') ? ' is-invalid' : '' }}">
                                        @foreach($categorias as $categoria)
                                            <option value="{{ $categoria->id }}" {{ $producto->Categoria_Producto == $categoria->id ? 'selected' : '' }}>{{ $categoria->Nombre_Categoria}}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('categoria_id'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('categoria_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="imagen" class="col-md-4 col-form-label text-md-right">{{ __('Imagen') }}</label>
                                <div class="col-md-6">
                                    <img style="width: 15rem" src="{{ $producto->Imagen_Producto }}" class="col-12 justify-content-center d-flex align-items-center my-4" alt="" srcset="">
                                    <input id="imagen" type="text" class="form-control{{ $errors->has('imagen') ? ' is-invalid' : '' }}" name="imagen" value="{{ $producto->Imagen_Producto }}" required autofocus>
                                    @if ($errors->has('imagen'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('imagen') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="form-group row mb-0">
                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        {{ __('Guardar') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection