<?php 

use Illuminate\Support\Facades\Route;

Route::get('/home', function(){
    return "Bonjour Laravel";
});

Route::get('/accuil',function(){
    return view('accueil');
})->name('accueil');

Route::get('/home/karim/17',function(){
    return 'Bonjour karim votre age est 17 ans';
});