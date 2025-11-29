@extends('layouts.app')
@section('content')
    <div class="container pt-4">
        <div class="row justify-content-around animate__animated animate__zoomIn">
            <div class="col-5 small-box bg-gradient-primary py-2 rounded" style="box-shadow: 1px 1px 25px 5px rgba(0, 0, 0, 0.178);">
              <div class="inner">
                <h3>{{count($collection)}}</h3>
                <p>Empleados Registrados</p>
              </div>
              <div class="icon">
                <i class="fas fa-user-plus"></i>
              </div>
              <a href="{{route('empleado.create')}}" class="small-box-footer">
                REGISTRAR MAS<i class="fas fa-arrow-circle-right m-3"></i>
              </a>
            </div>
        </div>

        <table class="container table table-bordered animate__animated animate__flipInX bordered" style="background: #0F2027;  /* fallback for old browsers */
        background: -webkit-linear-gradient(to right, #2C5364, #203A43, #0F2027);  /* Chrome 10-25, Safari 5.1-6 */
        background: linear-gradient(to right, #2C5364, #203A43, #0F2027); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
        opacity:0.9;
        ">
            <thead class="thead bordered">
                <tr>
                    <th class="col-5 text-white text-center">Nombre Completo</th>
                    <th class="col-5 text-white text-center">Correo Electronico</th>
                    <th class="col-2 text-white text-center">Opciones</th>
                </tr>
                </thead>
                <tbody>
                    @forelse ($collection as $item)
                    <tr class="">
                        <td class="text-white text-center">{{$item->name}}</td>
                        <td class="text-white text-center">{{$item->email}}</td>
                        <td class="text-white text-center">
                            <a href="{{route('empleado.edit',$item)}}" class="btn btn-warning">
                              <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{route('empleado.destroy',$item)}}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">
                                  <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                            
                        </td>
                    </tr>    
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-white">No hay empleados registrados</td>
                        </tr>
                    @endforelse
                    
                </tbody>
        </table>
        
    </div>
@endsection
