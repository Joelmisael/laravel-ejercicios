<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
Route::get('/ejercicios', function () {
    return view('ejercicios');
});

Route::post('/ejercicios', function (Request $request) {

    $resultado = "";
    $op = $request->opcion;

    if ($op == 1) {

        $a = $request->a;
        $b = $request->b;
        $c = $request->c;

        if ($a >= $b && $a >= $c) {
            $resultado = "El mayor es: $a";
        } elseif ($b >= $a && $b >= $c) {
            $resultado = "El mayor es: $b";
        } else {
            $resultado = "El mayor es: $c";
        }
    }

    elseif ($op == 2) {

        $n = $request->n;
        $contador = 0;

        for ($i = 1; $i <= $n; $i++) {
            if ($n % $i == 0) {
                $contador++;
            }
        }

        if ($contador == 2) {
            $resultado = "El numero es primo";
        } else {
            $resultado = "El numero no es primo";
        }
    }

    elseif ($op == 3) {

        $nombre = $request->nombre;
        $edad = $request->edad;

        $resultado = "Hola $nombre tienes $edad años";
    }

    return view('ejercicios', compact('resultado'));
});