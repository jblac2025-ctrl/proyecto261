<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AlumnosController;
use App\Models\Alumno;

Route::get('/', [HomeController::class, 'index']);


Route::get('/alumnos', [AlumnosController::class,'index']);
Route::get('/alumnos/crear', [AlumnosController::class,'create']);
Route::get('/alumnos/{id}', [AlumnosController::class,'show']);


Route::get('/docentes', function () {
    return "REGISTRO DE DOCENTES";
});

Route::get('/materia', function () {return "REGISTRO DE MATERIAS Y HORARIOS";});
// Get : peticiones para obtener datos
//Post: peticiones para enviar datos
// //Put peticiones para actualizar datos
//patch: peticiones para actualizar datos
//Delete: peticiones para eliminar datos

Route::get('prueba', function(){

/*  crear nuevo alumno
    $Alumno = new Alumno;
    $Alumno->nombre = "rosa";
    $Alumno->apellido_paterno = "yucra";
    $Alumno->apellido_materno = "magne";
    $Alumno->email = "rosa@gmail.com";
    $Alumno->save();

    return $Alumno;

para actualizar un alumno
   $Alumno = Alumno::where('nombre','Juan')->first();

   $Alumno->nombre = "rosa maria";
   $Alumno->save();
   return $Alumno;

   LISTAR TODOS LOS ALUMNOS
   $Alumno = Alumno::ALL();
    return $Alumno;
   
    eliminar un alumno
    $Alumnos = Alumno::find(1);
    $Alumnos->delete();
    return $Alumnos;
     */
});
