<?php

use Illuminate\Support\Facades\Route;

// Serve frontend Vue.js app
Route::get('/{any}', function () {
    return file_get_contents(public_path('app/index.html'));
})->where('any', '^(?!api|admin|up).*$');
