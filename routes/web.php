<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Ruta /hola que devuelva un texto.
Route::get('/hola', function () {
    return 'El Make es el mejor!';
});

// Ruta /usuario/{nombre} que devuelva un un saludo personalizado.
Route::get('/usuario/{nombre}', function ($nombre) {
    return 'Buenas tardes sr/a' . $nombre . '...';
});

// Ruta /suma/{a}/{b} que devuelva la suma de dos números.
Route::get('/suma/{a}/{b}', function ($a, $b) {
    return 'La suma de' . $a . '+' . $b . 'es: ' . ($a+$b);
});

// Ruta controlador inicio().
Route::get('/inicio', [PaginaController::class, 'inicio']);

// Ruta controlador contacto().
Route::get('/contacto', [PaginaController::class, 'contacto']);

