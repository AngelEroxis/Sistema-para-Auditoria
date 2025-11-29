@extends('layouts.app')
@section('content')
    <div class="container pb-5">
        @role('administrador')
        <div class="row justify-content-around">
            <div class="col-5 small-box bg-gradient-success">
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
            <div class="col-5 small-box bg-info">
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
                        <!-- Construct the card with style you want. Here we are using card-danger -->
            <!-- Then add the class direct-chat and choose the direct-chat-* contexual class -->
            <!-- The contextual class should match the card, so we are using direct-chat-danger -->
            <br>
            <div class="card bg-gradient-primary direct-chat direct-chat-danger animate__animated animate__fadeIn">
                <div class="card-header">
                <h3 class="card-title">CARRITO DE COMPRAS</h3>
                    <div class="card-tools">
                        <span data-toggle="tooltip" title="3 New Messages" class="badge badge-dark bg-warning">{{count($carrito)}}</span>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                <!-- Conversations are loaded here -->
                <div class="direct-chat-messages">
                    <table class="table mt-3 table-bordered table-hover">
                        <thead class="">
                            <tr>
                                <th class="text-center">Descripcion</th>
                                <th class="text-center">Imagen</th>
                                <th class="text-center">Precio</th>
                                <th class="text-center">Descuento</th>
                            </tr>
                        </thead>
                            <tbody>
                                @forelse ($carrito as $item)
                                <tr>
                                    <td class="text-center">
                                        <form action="{{route('carrito.destroy',$item)}}" class="d-flex" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger mx-5">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <p>
                                                {{$item->producto->Descripcion_Producto}}
                                            </p>
                                        </form>
                                    </td>
                                    <td class="text-center"><img src="{{$item->producto->Imagen_Producto}}" style="width: 5rem; border-radius:15px;" alt=""></td>    
                                    <td class="text-center" id="PrecioCarritoCompras{{$item->id}}">{{$item->producto->Precio_Producto}}</td>
                                    <td class="text-center" id="DescuentoCarritoCompras{{$item->id}}">{{$item->producto->Oferta_Producto}}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td>No hay productos en el carrito</td>
                                </tr>
                                @endforelse
                            </tbody>
                    </table>
                </div>
                <!-- /.direct-chat-pane -->
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <div class="input-group">
                        <span class="input-group-append">
                            <a href="{{route('pedidos.create')}}" class="btn btn-warning {{(count($carrito)==0)?'disabled':''}}" >REALIZAR PEDIDO</a>
                            <form action="{{route('carrito.destroy','borrar')}}" method="post">
                            @csrf
                            @method('DELETE')
                                <button type="submit" class="btn btn-danger mx-2" {{(count($carrito)==0)?'disabled':''}}>BORRAR CARRITO</button>
                            </form>
                        </span>
                    </div>
                    <input type="hidden" value="{{$carrito_id_max}}" id="ValorMaximo">
                    <input type="hidden" value="{{$carrito_id_min}}" id="ValorMinimo">
                </div>
                <!-- /.card-footer-->
            </div>

            <script>
                function CantidadCarritoCompras(e){
                    let Precio = document.getElementById(`PrecioCarritoCompras${e.getAttribute('id')}`).innerHTML;
                    let Descuento = document.getElementById(`DescuentoCarritoCompras${e.getAttribute('id')}`).innerHTML;
                    let Cantidad = e.value;
                    let SubTotal = (Precio - (Precio * Descuento)) * Cantidad;
                    document.getElementById(`SubTotalCarritoCompras${e.getAttribute('id')}`).innerHTML = SubTotal;
                    let ValorMinimo=document.getElementById('ValorMinimo').value;
                    let ValorMaximo=document.getElementById('ValorMaximo').value;
                    let valorFinal=0;
                    for(let i=ValorMinimo;i<=ValorMaximo;i++){
                        let valorSubTotal = document.getElementById(`SubTotalCarritoCompras${i}`).innerHTML;
                        valorFinal += parseFloat(valorSubTotal);
                    }
                    document.getElementById('MONTOFINAL').value = valorFinal;
                }
            </script>
            
            <!--/.direct-chat -->
        @endrole
        <form class="row justify-content-center animate__animated animate__fadeIn pt-3" action="{{route('productos.index')}}" method="get">
            <div class="container d-flex">
                <input type="text" name="buscar" class="col-11 form-control" placeholder="Buscar">
                <button type="submit" class="col-1 btn btn-primary">Buscar</button>
            </div>
        </form>
        <!------------------------------------------------------------------>
        @forelse($categorias as $categoria)
            <div class="row justify-content-around">
                <div class="col-12 py-4">
                    <h3 class="text-white animate__animated animate__fadeInUp">{{$categoria->Nombre_Categoria}}</h3>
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
                            <h5 class="card-title">{{$producto->Descripcion_Producto}}</h5>
                            <p class="card-text">Precio Unitario: {{$producto->Precio_Producto}} Bs.-</p>
                            @if($producto->Oferta_Producto > 0)
                                <p class="card-text">Con descuento: {{$producto->Precio_Producto-($producto->Precio_Producto * $producto->Oferta_Producto)}} Bs.-</p>
                            @endif
                                @role('cliente')
                                <div class="container justify-content-around d-flex">
                                    <form action="{{route('carrito.store')}}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id" value="{{$producto->id}}">
                                        <input type="submit" class="btn btn-primary" value="AGREGAR  AL CARRITO">
                                    </form>
                                </div>
                                @endrole
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="col-12">
                        <h3>No hay productos encontrados</h3>
                    </div>
                @endforelse
            </div>
        @empty
            <div class="col-12 mt-2">
                <h3 class="text-white">No hay productos encontrados</h3>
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
                                <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Digita el nombre" name="nombre">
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
                            <input type="text" class="form-control" name="codprod">
                        </div>
                        <div class="form-group">
                            <label>Descripción del Producto</label>
                            <input type="text" class="form-control" name="desprod">
                        </div>
                        <div class="form-group">
                            <label>Precio del Producto</label>
                            <input type="number" value="0" min="0" max="20000" step="0.01" class="form-control" name="precprod">
                        </div>
                        <div class="form-group">
                            <label>Descuento del Producto</label>
                            <select class="form-select" name="descuento" >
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
                        <div class="form-group">
                            <label>Categoria del Producto</label>
                            <select class="form-select" name="categoria" >
                                @foreach ($categorias as $categoria)
                                    <option value="{{$categoria->id}}">{{$categoria->Nombre_Categoria}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Url de la Imagen</label>
                            <input type="text" class="form-control" name="imgprod">
                        </div>
                    </div>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </form>
            </div>
        </div>
    </div>
@endsection
