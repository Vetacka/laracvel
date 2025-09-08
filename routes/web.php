<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/myhobby', function () {return 'my hobby is console and computer games';});

Route::controller(MainController::class)->group(function () {
    Route::get('/weather', 'index')->name('weather.index');
    Route::get('/weather/create', 'create')->name('weather.create');
    Route::post('/weather', 'store')->name('weather.store');
    Route::get('/weather/{record}/edit', 'edit')->name('weather.edit');
    Route::patch('/weather/{record}', 'update')->name('weather.update');
    Route::delete('/weather/{record}', 'destroy')->name('weather.delete');
    Route::get('/weather/first_or_create', 'firstOrCreate')->name('weather.firstOrCreate');
    Route::get('/weather/update_or_create', 'UpdateOrCreate')->name('weather.UpdateOrCreate');
    Route::get('/main', 'main')->name('main.index');
    
});