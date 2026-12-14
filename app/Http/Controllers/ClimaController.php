<?php

namespace App\Http\Controllers;

use App\Services\ClimaService;

class ClimaController extends Controller
{
    public function index(ClimaService $clima)
    {
        $datos = $clima->actual(4.71, -74.07);

        return view('clima.index', compact('datos'));
    }
}