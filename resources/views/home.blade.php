@extends('layouts.app')
@section('content')
    <div class="container-fluid pt-3" style="height: 100vh;">
        @role('administrador')
            <iframe src="https://www.sicoes.gob.bo/portal/index.php" frameborder="0" width="100%" height="100%" style=" border-radius:15px"></iframe>
        @endrole
        @role('empleado')
            <iframe src="https://www.sicoes.gob.bo/portal/index.php" frameborder="0" width="100%" height="100%" style=" border-radius:15px"></iframe>
        @endrole
        @role('cliente')
            <iframe src="https://elpotosi.net/" frameborder="0" width="100%" height="100%" style=" border-radius:15px"></iframe>
        @endrole
    </div>
@endsection
