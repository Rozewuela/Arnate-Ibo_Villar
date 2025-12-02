<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\studentinfocontroller;
use App\Http\Controllers\stallinfocontroller;


/*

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

/*
Route::get('/StudentRegistration', function () {
    return view('Registration'); 
})->name('student.register');

*/


//May Controller Part
//----> Student
//Student Login Page
route::get('/StudentLogInPage', [studentinfocontroller::class, 'index'])->name('student.login');

//Student registration Page
route::get('/StudentRegistration', [studentinfocontroller::class, 'register_student'])->name('student.register');

//Save Student Info
route::post('/StudentRegistration', [studentinfocontroller::class, 'studentinfo_save'])->name('studentinfo.save');

//Log In Verification
Route::post('/studlogin', [studentinfocontroller::class, 'authenticate'])->name('student.submit');


//Student Homepage
Route::get('/StudentHomepage', function () {
    return view('StudentHomepage');
})->name('student.home');


//----->  Stall  
//Student Login Page
route::get('/StallLogInPage', [stallinfocontroller::class, 'stalllog'])->name('stall.login');

//Stall registration Page
route::get('/StallRegistration', [stallinfocontroller::class, 'register_stall'])->name('stall.register');

//Stall registration Page
route::post('/StallRegistration', [stallinfocontroller::class, 'register_stall'])->name('stall.register');

//Save Stall Info
route::post('/StallRegistration', [stallinfocontroller::class, 'stallinfo_save'])->name('stallinfo.save');


//Stall Log In Verification
Route::post('/stalllogin', [stallinfocontroller::class, 'stallauthenticate'])->name('stall.submit');

//Stall Home Page
Route::get('/StallHomepage', function () {
    return view('StallHomepage'); 
})->name('stall.home');









