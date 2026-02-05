<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaginaController extends Controller
{
    // Método inicio()
    public function inicio(){
        return '¡Bienvenido!';
    }

    //Método contacto()
    public function contacto(){
        return 'Esta es la página de contacto.';
    }
}
