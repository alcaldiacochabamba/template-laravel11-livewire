@extends('layouts.user_type.auth')
@section('content')
<div class="card shadow-sm">
    <div class="card-header  text-dark">
        <h5>Editar Sitio</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('sitios.update', $sitio->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Código</label>
                    <input type="text" name="codigo" class="form-control" value="{{$sitio->codigo}}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tipo</label>
                    <input type="text" name="tipo" class="form-control" value="{{$sitio->tipo}}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Superficie</label>
                    <input type="text" name="superficie" class="form-control" value="{{$sitio->superficie}}" required>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Actividad</label>
                    <input type="text" name="actividad" class="form-control" value="{{$sitio->actividad}}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Horario Funcionamiento</label>
                    <input type="text" name="horario_funcionamiento" class="form-control" value="{{$sitio->horario_funcionamiento}}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Dias Funcionamiento</label>
                    <input type="text" name="dias_funcionamiento" class="form-control" value="{{$sitio->dias_funcionamiento}}" required>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Georeferencia</label>
                    <input type="text" name="georeferencia" class="form-control" value="{{$sitio->georeferencia}}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Acera</label>
                    <input type="text" name="acera" class="form-control" value="{{$sitio->acera}}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Sindicato</label>
                    <input type="text" name="sindicato" class="form-control" value="{{$sitio->sindicato}}" required>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Estado</label>
                    <input type="text" name="estado" class="form-control" value="{{$sitio->estado}}" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Ubicación</label>
                <textarea name="ubicacion" class="form-control"  required>{{$sitio->ubicacion}}</textarea>
            </div>
            <button class="btn btn-warning text-dark">Actualizar</button>
            <a href="{{ route('sitios.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
