<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class TasaCambioService
{
    public function copPorUsd(): ?float
    {
        try {
            $respuesta = Http::timeout(10)->get(config('services.divisa.url'));

            if ($respuesta->failed()) {
                return null;
            }

            $tasa = $respuesta->json('rates.COP');

            return is_numeric($tasa) ? (float) $tasa : null;
        } catch (Throwable $e) {
            return null;
        }
    }
}
