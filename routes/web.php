<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', function () {
    return view('home');
});
Route::post('/submit-calculate', function (Request $request) {
    $num1 = $request->input('num1');
    $num2 = $request->input('num2');
    //dd($request->all())
    $sum=$num1+$num2;
    return view('home', compact('num1','num2','sum'));
 });
