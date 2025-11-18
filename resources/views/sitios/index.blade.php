@extends('layouts.user_type.auth')
@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">    
<div class="card shadow-sm">
    <div class="card-header  text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Listado de Sitios</h5>
        <a href="{{ route('sitios.create') }}" class="btn btn-light btn-sm">+ Nuevo Sitio</a>
    </div>
    <div class="card-body">
        @if ($message = Session::get('success'))
            <div class="alert alert-success">{{ $message }}</div>
        @endif

        <table id="tablaSitios" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Código</th>
                    <th>Tipo</th>
                    <th>Ubicación</th>
                    <th>Estado</th>
                    <th width="120">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sitios as $sitio)
                    <tr>
                        <td>{{ $sitio->id }}</td>
                        <td>{{ $sitio->codigo }}</td>
                        <td>{{ $sitio->tipo }}</td>
                        <td>{{ $sitio->ubicacion }}</td>
                        <td>{{ $sitio->estado }}</td>
                        <td class="text-center">
                            <form action="{{ route('sitios.editar') }}" method="POST">
                                @csrf
                                <input type="text" name="sitio_id" value="{{ $sitio->id }}" hidden>
                                <button class="btn btn-warning btn-sm">Editar</button>
                            </form>
                           
                            <form action="{{ route('sitios.destroy', $sitio->id) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este sitio?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>   
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script>
    $('#tablaSitios').DataTable( {
        responsive: true,
        paging: true,        
        searching: true,   
        ordering: true,     
        lengthChange: true   
    });
</script>
@endsection


