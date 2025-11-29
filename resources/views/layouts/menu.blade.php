<!-- need to remove -->
<li class="nav-item">
    <a href="{{ route('home') }}" class="nav-link text-white animate__animated animate__fadeInLeft {{ Request::is('home') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Home</p>
    </a>
    <a href="{{ route('user.edit',['user'=>Auth::user()]) }}" class="nav-link text-white animate__animated animate__fadeInLeft {{ Request::is('user/'.Auth::user()->id.'/edit') ? 'active' : '' }}">
        
        <i class="nav-icon fas fa-user"></i>
        <p>Editar Perfil</p>
    </a>
    @role('administrador')
    <a href="{{ route('empleado.index') }}" class="nav-link text-white animate__animated animate__fadeInLeft {{ Request::is('empleado') ? 'active' : '' }}">
        <i class="nav-icon fas fa-user"></i>
        <p>Empleados</p>
    </a>
    @endrole
    @role('administrador')
    <a href="{{ route('cliente.index') }}" class="nav-link text-white animate__animated animate__fadeInLeft {{ Request::is('cliente') ? 'active' : '' }}">
        <i class="nav-icon fas fa-user"></i>
        <p>Clientes</p>
    </a>
    @endrole
    @role('administrador')
    <a href="{{ route('productos.index') }}" class="nav-link text-white animate__animated animate__fadeInLeft {{ Request::is('productos') ? 'active' : '' }}">
        <i class="nav-icon fas fa-shopping-cart"></i>
        <p>Productos</p>
    </a>
    @endrole
    @role('cliente')
    <a href="{{ route('productos.index') }}" class="nav-link text-white animate__animated animate__fadeInLeft {{ Request::is('productos') ? 'active' : '' }}">
        <i class="nav-icon fas fa-shopping-cart"></i>
        <p>Productos</p>
    </a>
    @endrole
    <a href="{{ route('pedidos.index') }}" class="nav-link text-white animate__animated animate__fadeInLeft {{ Request::is('pedidos') ? 'active' : '' }}">
        <i class="nav-icon fas fa-pager"></i>
        <p>Pedidos</p>
    </a>
    <a href="{{ route('cotizacion.index') }}" class="nav-link text-white animate__animated animate__fadeInLeft {{ Request::is('cotizacion') ? 'active' : '' }}">
        <i class="nav-icon fas fa-pallet"></i>
        <p>Cotizaciones</p>
    </a>
    @role('administrador')
    <a href="{{ route('venta.index') }}" class="nav-link text-white animate__animated animate__fadeInLeft {{ Request::is('venta') ? 'active' : '' }}">
        <i class="nav-icon fas fa-coins"></i>
        <p>Ventas</p>
    </a>
    @endrole
    @role('empleado')
    <a href="{{ route('venta.index') }}" class="nav-link text-white animate__animated animate__fadeInLeft {{ Request::is('venta') ? 'active' : '' }}">
        <i class="nav-icon fas fa-coins"></i>
        <p>Ventas</p>
    </a>
    @endrole
    @role('empleado')
    <a href="{{ route('reunion.index') }}" class="nav-link text-white animate__animated animate__fadeInLeft {{ Request::is('reunion') ? 'active' : '' }}">
        <i class="nav-icon fas fa-signal"></i>
        <p>Reuniones Virtuales</p>
    </a>
    @endrole


        {{--RECUPERAR CANTIDAD DE REUNIONES A PARTIR DEL MODELO--}}
        @php
            $reuniones = App\Models\Reunion::all();
            $cantidad = count($reuniones);
        @endphp
        @foreach($reuniones as $reunion)
        {{--recuperar  el index--}}
        @if($reunion->id == 1)
            @role('administrador')
                <a href="{{ route('reunion.index') }}" class="nav-link text-white animate__animated animate__fadeInLeft {{ Request::is('reunion') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-signal"></i>
                    <p>REUNION GENERAL</p>
                </a>
            @elserole('empleado')
                <a href="{{ route('reunion.index') }}" class="nav-link text-white animate__animated animate__fadeInLeft {{ Request::is('reunion') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-signal"></i>
                    <p>REUNION GENERAL</p>
                </a>
            @elserole('cliente')
                <a href="{{ route('reunion.index') }}" class="nav-link text-white animate__animated animate__fadeInLeft {{ Request::is('reunion') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-signal"></i>
                    <p>Consultas en VIVO</p>
                </a>
            @endrole
        @else
            
            @role('administrador')
                <div class="container d-flex mt-1">
                    <a href="{{ route('reunion.show',$reunion->id) }}" class="nav-link col-8 text-white animate__animated animate__fadeInLeft {{ Request::is('reunion') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-signal"></i>
                        <p>SALA {{
                            //index de la iteracion
                            $reunion->id
                        }}</p>
                    </a>
                    <form action="{{route('reunion.destroy', $reunion->id)}}" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            @elserole('empleado')
                <div class="container d-flex mt-1">
                    <a href="{{ route('reunion.show',$reunion->id) }}" class="nav-link col-8 text-white animate__animated animate__fadeInLeft {{ Request::is('reunion') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-signal"></i>
                        <p>SALA {{
                            //index de la iteracion
                            $reunion->id
                        }}</p>
                    </a>
                    <form action="{{route('reunion.destroy', $reunion->id)}}" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            @elserole('cliente')
        
                <a href="{{ route('reunion.show',$reunion->id) }}" class="nav-link text-white animate__animated animate__fadeInLeft {{ Request::is('reunion') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-signal"></i>
                    <p>SALA {{
                        //index de la iteracion
                        $reunion->id
                    }}</p>
                </a>
            @endrole
        @endif
        @endforeach
        
</li>
