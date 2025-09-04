@extends('layouts.user_type.auth')
@section('content')
  <main class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg ">
    <div class="container-fluid py-4">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <h6>Detalle Deuda</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
              <div class="table-responsive p-0">
                @if($data['status'] == false)
                    <h3 class="text-center">Sitio Municipal, sin deudas pendientes!! </h3>
                @else
                    <div class="row">
                    @foreach($data['data'] as $item)
                        <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card shadow border-0 h-100">
                            <div class="card-body">
                            <h5 class="card-title text-primary fw-bold">
                                {{ $item['razon_social'] }}
                            </h5>
                            <h6 class="text-muted">Gestión: {{ $item['gestion'] }}</h6>
                            <p class="mb-2"><strong>Código:</strong> {{ $item['codigo'] }}</p>
                            <p class="mb-2"><strong>Actividad:</strong> {{ $item['actividad'] }}</p>
                            <p class="mb-2"><strong>Dirección:</strong> {{ $item['direccion'] }}</p>
                            <p class="mb-2"><strong>Superficie:</strong> {{ $item['superficie'] }} m²</p>
                            <p class="mb-2"><strong>Tipo:</strong> {{ $item['tipo'] }}</p>
                            <p class="mb-2"><strong>CI / NIT:</strong> {{ $item['ci'] }}</p>
                            
                            <div class="mt-3 p-2 bg-light rounded">
                                <p class="mb-1"><strong>Deuda:</strong> 
                                <span class="text-danger fw-bold">{{ number_format($item['deuda'], 2) }} Bs.</span>
                                </p>
                                <p class="mb-1"><strong>Descuento:</strong> {{ $item['descuento'] }} Bs.</p>
                                <p class="mb-1"><strong>Interés:</strong> {{ $item['interes'] }} Bs.</p>
                                <p class="mb-1"><strong>Multa IDF:</strong> {{ $item['multaidf'] }} Bs.</p>
                                <p class="mb-0"><strong>Multa OP:</strong> {{ $item['multaop'] }} Bs.</p>
                            </div>
                            </div>
                            <div class="card-footer bg-transparent">
                            <span class="badge bg-info">Zona: {{ $item['zona'] }}</span>
                            @if($item['sindicato'])
                                <span class="badge bg-secondary">Sindicato: {{ $item['sindicato'] }}</span>
                            @endif
                            <span class="badge bg-warning text-dark">Patente: {{ $item['patente'] }}</span>
                            </div>
                        </div>
                        </div>
                    @endforeach
                    </div>
                @endif                    
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
@endsection

