@extends('layouts.user_type.auth')
@section('content')
  <main class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg ">
    <div class="container-fluid py-4">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <h6>Pagos Sitio</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
              <div class="table-responsive p-0">
                @if($data['status'] == false)
                    <h3 class="text-center">Pagos para el Sitio Municipal no encontrados!! </h3>
                @else
                    <div class="row">
                        @foreach($data['data'] as $pago)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card shadow border-0 h-100">
                            <div class="card-body">
                                <h5 class="card-title text-success fw-bold">
                                💵 Pago Gestión {{ $pago['gestion'] }}
                                </h5>
                                <h6 class="text-muted">Nro. Comprobante: {{ $pago['nro_comprob'] }}</h6>

                                <p class="mb-2"><strong>Patente:</strong> {{ $pago['patente'] }}</p>
                                <p class="mb-2"><strong>Mes:</strong> {{ $pago['mes'] }}</p>
                                <p class="mb-2"><strong>Tipo Pago:</strong> {{ $pago['TIPOPAGO'] }}</p>
                                <p class="mb-2"><strong>Fecha Pago:</strong> {{ $pago['fecha_pago'] }}</p>

                                <div class="mt-3 p-2 bg-light rounded">
                                <p class="mb-1"><strong>Descuento:</strong> 
                                    <span class="text-primary fw-bold">Bs {{ number_format($pago['descuento'], 2) }}</span>
                                </p>
                                <p class="mb-1"><strong>Descuento App:</strong>Bs {{ number_format($pago['descuentoapp'], 2) }}</p>
                                <p class="mb-1"><strong>Mantenimiento de Valor:</strong>Bs {{ number_format($pago['man_valor'], 2) }}</p>
                                <p class="mb-1"><strong>Interés:</strong>Bs {{ number_format($pago['interes'], 2) }}</p>
                                <p class="mb-1"><strong>Multa Mora:</strong>Bs {{ number_format($pago['multa_mora'], 2) }}</p>
                                <p class="mb-1"><strong>Multa IDF:</strong>Bs {{ number_format($pago['multa_idf'], 2) }}</p>
                                </div>

                                @if($pago['OBSERVACIONES'])
                                <p class="mt-3 text-muted"><em>Obs: {{ $pago['OBSERVACIONES'] }}</em></p>
                                @endif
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

