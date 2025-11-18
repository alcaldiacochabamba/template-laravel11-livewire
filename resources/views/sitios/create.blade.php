@extends('layouts.user_type.auth')
@section('content')
<div class="card shadow-sm">
    <div class="card-header  text-white">
        <h5>Nuevo Sitio</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('sitios.store') }}" method="POST">
            @csrf
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Código</label>
                    <input type="text" name="codigo" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tipo</label>
                    <input type="text" name="tipo" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Superficie</label>
                    <input type="text" name="superficie" class="form-control" required>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Actividad</label>
                    <input type="text" name="actividad" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Horario Funcionamiento</label>
                    <input type="text" name="horario_funcionamiento" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Dias Funcionamiento</label>
                    <input type="text" name="dias_funcionamiento" class="form-control" required>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Georeferencia</label>
                    <input type="text" name="georeferencia" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Acera</label>
                    <input type="text" name="acera" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Sindicato</label>
                    <input type="text" name="sindicato" class="form-control" required>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Estado</label>
                    <input type="text" name="estado" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Ubicación</label>
                <textarea name="ubicacion" class="form-control" required></textarea>
            </div>
            <button class="btn btn-success">Guardar</button>
            <a href="{{ route('sitios.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
