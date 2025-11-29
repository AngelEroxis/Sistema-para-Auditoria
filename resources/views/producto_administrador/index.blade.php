@extends('layouts.app')
@section('content')
    <div class="container pt-4">
        @role('administrador')
        <div class="row justify-content-around">
            <div class="col-5 small-box bg-gradient-success animate__animated animate__zoomIn">
                <div class="inner">
                  <h3>{{count($productos)}}</h3>
                  <p>Productos Registrados</p>
                </div> 
                <div class="icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <button type="button" class="btn btn-success mb-2 col-12 justify-content-center align-items-center" data-bs-toggle="modal" data-bs-target="#exampleModal1">
                  REGISTRAR MAS<i class="fas fa-arrow-circle-right ml-3"></i>
                </button>
            </div>
            <div class="col-5 small-box bg-info animate__animated animate__zoomIn">
                <div class="inner">
                  <h3>{{count($categorias)}}</h3>
                  <p>Categorias Registradas</p>
                </div>
                <div class="icon">
                  <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="row justify-content-around">
                    <button type="button" class="btn btn-info mb-2 col-5 justify-content-center align-items-center" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        REGISTRAR MAS
                    </button>
                    
                    <a href="{{route('categoria.index')}}" class="btn btn-info mb-2 col-5 justify-content-center align-items-center">
                        MAS OPCIONES<i class="fas fa-plus mx-3"></i>
                    </a>
                </div>
                
              </div>
        </div>
        @endrole
        @role('cliente')
            <!---CARRITO DE COMPRAS-->
            CARRITO DE COMPRAS
        @endrole
        @if($categorias->count()>0)
            <form class="row justify-content-center animate__animated animate__fadeIn pt-3" action="{{route('productos.index')}}" method="get">
                <div class="container d-flex justify-content-center">
                    <input type="text" name="buscar" class="col-9 form-control" placeholder="Buscar">
                    <button type="submit" class="col-1 btn btn-primary mx-4">Buscar</button>
                </div>
            </form>
        @endif
        <!------------------------------------------------------------------>
        @forelse($categorias as $categoria)
            <div class="row justify-content-around">
                <div class="col-12 py-4">
                    <h3 class="text-white animate__animated animate__fadeInUp">
                        {{$categoria->Nombre_Categoria}}
                    </h3>
                </div>
                @forelse ($productos as $producto)
                    @if($producto->Categoria_Producto == $categoria->id)
                        <div class="card animate__animated animate__backInUp" style="background: #00c6ff;  /* fallback for old browsers */
                        background: -webkit-linear-gradient(to right, #0072ff, #00c6ff);  /* Chrome 10-25, Safari 5.1-6 */
                        background: linear-gradient(to right, #0072ff, #00c6ff); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
                        width: 18rem;">
                            @if($producto->Oferta_Producto > 0)
                                <div class="ribbon-wrapper ribbon-xl">
                                    <div class="ribbon bg-danger text-xl">
                                        <h6>DESCUENTO {{$producto->Oferta_Producto * 100}}%</h6>
                                    </div>
                                </div>
                            @endif
                            <img src="{{$producto->Imagen_Producto}}" class="card-img-top pt-2" width="" alt="..." style="width:100%; height:15rem ">
                            <div class="card-body">
                            <h5 class="card-title text-center">
                                <strong class="text-white text-center">
                                    {{$producto->Descripcion_Producto}}
                                </strong>
                            </h5>
                                <p class="card-text text-white py-1">Precio Unitario: {{$producto->Precio_Producto}} Bs.-</p>
                            @if($producto->Oferta_Producto > 0)
                                <p class="card-text text-white py-1">Con descuento: {{$producto->Precio_Producto-($producto->Precio_Producto * $producto->Oferta_Producto)}} Bs.-</p>
                            @endif
                                @role('cliente')
                                <div class="container justify-content-around d-flex">
                                    <a href="#" class="btn btn-primary">Agregar al carrito</a>
                                </div>
                                @endrole
                                @role('administrador')
                                <div class="container justify-content-around d-flex">
                                    <a href="{{route('productos.edit',$producto)}}" class="btn btn-warning">Editar</a>
                                    <form method="POST" action="{{route('productos.destroy',$producto)}}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Eliminar</button>
                                    </form>
                                </div>
                                @endrole
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="col-12">
                        <h3 class="text-white mt-1">No existe productos encontrados</h3>
                    </div>
                @endforelse
            </div>
        @empty
            <div class="col-12 mt-5 text-white">
                <h3>No hay categorias registradas</h3>
            </div>
        @endforelse


        <!------------------------------------------------------------------>
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">REGISTRO DE CATEGORIAS</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{route('categoria.store')}}" method="post">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Nombre de Categoria</label>
                                <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Digita el nombre" name="nombre" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
        
    </div>
    <!-- Modal -->
    <div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">REGISTRO DE PRODUCTOS</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{route('productos.store')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Codigo de Producto</label>
                            <input type="text" class="form-control" name="codprod" required>
                        </div>
                        <div class="form-group">
                            <label>Descripción del Producto</label>
                            <input type="text" class="form-control" name="desprod" required>
                        </div>
                        <div class="form-group">
                            <label>Precio del Producto</label>
                            <input type="number" value="0" min="0" max="20000" step="0.01" class="form-control" name="precprod" required>
                        </div>
                        <div class="form-group">
                            <label>Descuento del Producto</label>
                            <select class="form-select" name="descuento" required>
                                <option value="0" selected>0%</option>
                                <option value="0.1">10%</option>
                                <option value="0.2">20%</option>
                                <option value="0.3">30%</option>
                                <option value="0.4">40%</option>
                                <option value="0.5">50%</option>
                                <option value="0.6">60%</option>
                                <option value="0.7">70%</option>
                                <option value="0.8">80%</option>
                                <option value="0.9">90%</option>
                                <option value="1">100%</option>
                            </select>
                        </div>
                        @if($categorias->count()>0)
                            <div class="form-group">
                                <label>Categoria del Producto</label>
                                <select class="form-select" name="categoria" required>
                                    @foreach ($categorias as $categoria)
                                        <option value="{{$categoria->id}}">{{$categoria->Nombre_Categoria}}</option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <div class="form-group">
                                <label>Categoria del Producto</label>
                                <select class="form-select" name="categoria" disabled>
                                    <option value="0">No hay categorias registradas</option>
                                </select>
                                <span class="text-danger">NO EXISTE CATEGORIAS REGISTRADAS, DEBE REGISTRAR AL MENOS 1</span>
                            </div>
                        @endif
                        <div class="form-group">
                            <label>Url de la Imagen</label>
                            <input type="text" class="form-control" name="imgprod" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    @if($categorias->count()>0)
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    @else
                        <button type="submit" class="btn btn-primary" disabled>Guardar</button>
                    @endif
                </form>
            </div>
        </div>
    </div>
@endsection
