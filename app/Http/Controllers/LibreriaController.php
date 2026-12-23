<?php

namespace App\Http\Controllers;

use App\Models\Libreria;

class LibreriaController extends Controller
{
    public function index()
    {
        $librerias = Libreria::all();

        return view('nosotros', compact('librerias'));
    }
}
