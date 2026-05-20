<?php

use App\Http\Controllers\ShortlinkController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/api/links', [ShortlinkController::class, 'create']);
Route::get('/api/links', [ShortlinkController::class, 'index']);
Route::get('/{code}', [ShortlinkController::class, 'redirect'])
    ->where('code', '[a-zA-Z0-9]+');
