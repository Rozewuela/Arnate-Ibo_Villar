<?php

use Illuminate\Support\Facades\Route;

Route::get('/StudentHomepage', function () {
    return view('StudentHomepage');
})->name('student.home');

Route::get('/StallsInfo', function () {
    return view('StallsInfo');
})->name('stall-info');

Route::get('/StallsList', function () {
    return view('StallsList');
})->name('stall-list');

Route::get('/MenuList', function () {
    return view('MenuList');
})->name('menu-list');

Route::get('/stalls', function () {
    return view('stalls'); 
})->name('stalls.index');

Route::get('/about-us', function () {
    return view('AboutUs'); 
})->name('about-us');



Route::get('/StallHomepage', function () {
    return view('StallHomepage'); 
})->name('stallhomepage');

Route::get('/StudentLogInPage', function () {
    return view('StudentLogInPage');
})->name('about-us');

Route::get('/StallAddMenu', function () {
    return view('StallAddMenu'); 
})->name('StallAddMenu');




