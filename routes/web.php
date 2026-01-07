<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::controller(BlogController::class)->group(function(){

Route::get('/','index')->name('blog.index');

Route::get('/create','create')->name('blog.create')->middleware('auth');
Route::post('/','store')->middleware('auth');


Route::get('/{blog}/edit','edit')->name('blog.edit')->middleware('auth');
Route::patch('/{blog}','update')->name('blog.update')->middleware('auth');


Route::delete('/{blog}/delete','destroy')->name('blog.destroy')->middleware('auth');


Route::get('/{blog}','show')->name('blog.show')->whereNumber('blog');


});



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
