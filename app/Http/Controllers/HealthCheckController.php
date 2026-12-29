<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Throwable;

class HealthCheckController
{
    public function __invoke(): Response
    {
        try {
            DB::select('SELECT 1');
        } catch (Throwable) {
            return response('Unavailable', 503, ['Cache-Control' => 'no-store', 'Content-Type' => 'text/plain']);
        }

        return response('OK', 200, ['Cache-Control' => 'no-store', 'Content-Type' => 'text/plain']);
    }
}
