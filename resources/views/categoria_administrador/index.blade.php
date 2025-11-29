@extends('layouts.app')
@section('content')
    <div class="container pt-4 animate__animated animate__zoomIn">
      <table class="table table-bordered animate__animated animate__flipInX">
        <thead class="thead">
          <tr>
            <th class="col-10 text-white text-center">Descripcion de la categoria</th>
            <th class="col-2 text-white text-center">Opciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($categorias as $categoria)
            <tr>
              <td class="text-center text-white">{{$categoria->Nombre_Categoria}}</td>
              <td class="text-center">
                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#staticBackdrop{{$categoria->id}}">
                  <i class="fa fa-edit"></i>
                </button>
                <form action="{{route('categoria.destroy',$categoria->id)}}" method="post" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="2" class="text-center text-white">No hay categorias registradas</td>
            </tr>
            
          @endforelse
        </tbody>
      </table>
      
    </div>
    <!-- Modal -->
    @foreach($categorias as $categoria)
      <div class="modal fade" id="staticBackdrop{{$categoria->id}}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <form action="{{route('categoria.update',$categoria)}}" method="POST" class="modal-dialog">
          @csrf
          @method('PUT')
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="staticBackdropLabel">Modal title</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label for="">Nombre de la categoria</label>
                <input type="text" class="form-control" name="Nombre_Categoria" value="{{$categoria->Nombre_Categoria}}">
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
          </div>
        </form>
      </div>
    @endforeach
@endsection
