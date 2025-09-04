@extends('layouts.user_type.auth')
@section('content')
  <main class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg ">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <div class="container-fluid py-4">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <h6>Table</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
              <div class="table-responsive p-0">
                <!-- date table-->
                  <table id="example" class="data-table dataTable no-footer dtr-inline collapsed"  >
                    <thead>
                      <tr>
                        <th>Nro.</th>
                        <th>Codigo Licencia</th>
                        <th>Razon Social</th>
                        <th>C.I. / NIT</th>
                        <th>Superf. (m2)</th>
                        <th>Fecha Inicio</th>
                        <th>Estado</th>
                        <th>Direccion</th>
                        <th>Opciones</th>
                      </tr>
                    </thead>
                    <tbody>
                      @php($cont = 1)  
                      @foreach($sitios as $sitio)   
                        <tr>
                          <td>{{$cont}}</td>
                          <td>{{$sitio->codigo_licencia}}</td>
                          <td>{{$sitio->adjudicatario}}</td>
                          <td>{{$sitio->ci}}</td>
                          <td>{{$sitio->superficie}}</td>
                          <td>{{$sitio->fecha_reg}}</td>
                          <td>{{$sitio->estado}}</td>
                          <td>{{$sitio->direccion}}</td>
                          <td>
                            <form action="{{route('detalle_deuda')}}" method="post" >
                              @csrf
                              <input type="hidden" name="codigo_licencia" value="{{$sitio->codigo_licencia}}">
                              <button class="btn btn-warning" title="Detalle Deuda"><i class="fa-solid fa-file-invoice-dollar"></i></button>
                            </form>
                            
                            <form action="{{route('datos_sitio')}}" method="post" >
                              @csrf
                              <input type="hidden" name="codigo_licencia" value="{{$sitio->codigo_licencia}}">
                              <button class="btn btn-success" title="Datos Sitio"><i class="fa-solid fa-map-location-dot"></i></button>
                            </form>
                            
                            <form action="{{route('pagos_sitio')}}" method="post" >
                              @csrf
                              <input type="hidden" name="codigo_licencia" value="{{$sitio->codigo_licencia}}">
                              <button class="btn btn-info" title="Pagos Sitio"><i class="fa-solid fa-money-check-dollar"></i></button>
                            </form>
                          </td>
                        </tr>
                      @php($cont++)
                      @endforeach
                    </tbody>
                  </table>
                <!-- end date table-->  
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
  <!-- DataTables -->

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script>
  $('#example').DataTable( {
    responsive: true,
    paging: true,        
    searching: true,   
    ordering: true,     
    lengthChange: true   
  });
</script>
@endsection

