@extends('layouts.user_type.auth')
@section('content')
  <main class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg ">
    <div class="container-fluid py-4">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <h6>Datos Sitio</h6>
            </div>
                <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                <div class="row justify-content-center">
                    <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card shadow border-0 h-100">
                        <div class="card-body">
                        <h5 class="card-title text-primary fw-bold">{{ $data['data']['Razon_Social'] }}</h5>
                        <h6 class="text-muted">Tipo Actividad: {{ $data['data']['TIPO_ACTIVIDAD'] }}</h6>
                        <p class="mb-2"><strong>Código Licencia:</strong> {{ $data['data']['Codigo_Licencia'] }}</p>
                        <p class="mb-2"><strong>Tipo Sitio:</strong> {{ $data['data']['TIPO_SITIO'] }}</p>
                        <p class="mb-2"><strong>Actividad:</strong> {{ $data['data']['Descripcion_actividad'] }}</p>
                        <p class="mb-2"><strong>Dirección:</strong> {{ $data['data']['Direccion'] }}</p>
                        <p class="mb-2"><strong>Fecha Inicio:</strong> {{ $data['data']['Fecha_inicio'] }}</p>
                        <p class="mb-2"><strong>Zona:</strong> {{ $data['data']['Zona_fh'] }}</p>
                        <p class="mb-2"><strong>Superficie:</strong> {{ $data['data']['Superficie'] }} m²</p>
                        <p class="mb-2"><strong>Ancho:</strong> {{ $data['data']['ANCHO'] }} m</p>
                        <p class="mb-2"><strong>Largo:</strong> {{ $data['data']['LARGO'] }} m</p>
                        <p class="mb-2"><strong>CI:</strong> {{ $data['data']['Ci'] }}</p>
                        <p class="mb-2"><strong>Lugar Expedición:</strong> {{ $data['data']['Lugar_exp'] }}</p>
                        <p class="mb-2"><strong>Estado:</strong> {{ $data['data']['estado'] }}</p>
                        <p class="mb-2"><strong>Observaciones:</strong> {{ $data['data']['Observaciones'] }}</p>
                        <p class="mb-2"><strong>Fecha Registro:</strong> {{ $data['data']['Fecha_reg'] }}</p>
                        </div>
                        <div class="card-footer bg-transparent">
                        @if($data['data']['SINDICATO'])
                            <span class="badge bg-secondary">Sindicato: {{ $data['data']['SINDICATO'] }}</span>
                        @endif
                        @if($data['data']['EVENTO'])
                            <span class="badge bg-warning text-dark">Evento: {{ $data['data']['EVENTO'] }}</span>
                        @endif
                        @if($data['data']['ACERA'])
                            <span class="badge bg-info">Acera: {{ $data['data']['ACERA'] }}</span>
                        @endif
                        @if($data['data']['CALLE1'] || $data['data']['CALLE2'])
                            <span class="badge bg-success">Calles: {{ $data['data']['CALLE1'] }} {{ $data['data']['CALLE2'] }}</span>
                        @endif
                        </div>
                    </div>
                    </div>
                </div>                
                </div>
                </div>
          </div>
        </div>
      </div>
    </div>
  </main>
@endsection

