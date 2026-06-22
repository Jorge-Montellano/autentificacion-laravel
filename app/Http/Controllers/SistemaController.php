<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SistemaController extends Controller
{
    public function dashboard()
    {
        return view('dashboard.dashboard');
    }

    public function clientes()
    {
        return view('cliente.clientes');
    }

    public function reportes()
    {
        return view('reporte.reportes');
    }
}
