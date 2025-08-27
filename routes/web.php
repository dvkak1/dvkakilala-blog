<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view(view: 'welcome');
});

Route::get(uri:'/create', action: function(){
    return view('create');
});

Route::get(uri:'/posts', action: function(){
    return view('posts');
});


Route::get('/dashboard', action: function () {
    return view('dashboard');
})->middleware(middleware: ['auth', 'verified'])->name(name: 'dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


