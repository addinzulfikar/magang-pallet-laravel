<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get("halo", function () {
    return view("test",[
       'nama' => 'Addin',
       'jam' => "Jauh pake helem" ,
    ]);
});