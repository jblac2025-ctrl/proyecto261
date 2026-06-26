<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AlumnosController extends Controller
{
    //
    public function index()
    {
        return view('alumnos.index');
        
    }

    public function create()
    {
        return view('alumnos.create');
    }
    public function show($id)
    {
        return "MOSTRAR ALUMNO CON ID: {$id}";
    }

}


