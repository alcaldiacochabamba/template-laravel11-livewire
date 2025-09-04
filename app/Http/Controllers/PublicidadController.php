<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class PublicidadController extends Controller
{
    public function index()
    {
        //<script src="{{asset('assets')}}/js/jquery.js"></script>
        //<script src="{{asset('assets')}}/js/datatable.js"></script>
        //  <link rel="stylesheet" href="{{asset('assets')}}/css/datatable.css">
        $sitios = DB::table('sitios_municipales')->get();
        //dd($sitios);
        return view('tables', compact('sitios'));
    }
    public function detalledeuda(Request $request){
        $response = Http::asForm()->post('https://wsnotributarios.cochabamba.bo/sitios-municipales/webservice.php', [
            'submit' => 'deuda-sitio',
            'codigo_licencia' => $request->codigo_licencia,
        ]);
        $data = $response->json();
        return view('detalle_deuda', compact('data'));
    }
    public function datossitio(Request $request){
        $response = Http::asForm()->post('https://wsnotributarios.cochabamba.bo/sitios-municipales/webservice.php', [
            'submit' => 'sitio',
            'codigo_sitio' => $request->codigo_licencia,
        ]);
        $data = $response->json();
        //dd($data);
        return view('datos_sitio', compact('data'));
    }
    public function pagossitio(Request $request){
        $response = Http::asForm()->post('https://wsnotributarios.cochabamba.bo/sitios-municipales/webservice.php', [
            'submit' => 'pagos-sitios',
            'codigo_sitio' => $request->codigo_licencia,
        ]);
        $data = $response->json();
        return view('pagos_sitio', compact('data'));
    }
}
