<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureFrontendTokenIsValid;

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
Route::view('/admin/tasks', 'admin.tasks')->name('admin.tasks');
Route::view('/user/tasks', 'user.tasks')->name('user.tasks');



// fallback root
Route::get('/', function(){
    return redirect()->route('login');
});

// Route::get('/', function () {
//     return view('welcome');
// });
