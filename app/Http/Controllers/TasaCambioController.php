<?php

namespace App\Http\Controllers;

use App\Services\TasaCambioService;

class TasaCambioController extends Controller
{
    public function index(TasaCambioService $servicio)
    {
        $trmCop = $servicio->copPorUsd();

        return view('licores.tasa', compact('trmCop'));
    }
}
