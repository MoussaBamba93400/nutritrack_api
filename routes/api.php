<?php

use Illuminate\Support\Facades\Route;

// Test route - accessible at /api
Route::get('/', function () {
    return response()->json(['message' => 'Hello World']);
});

// Auto-load all route files from routes/api/ folder
foreach (glob(__DIR__.'/api/*.php') as $routeFile) {
    require $routeFile;
}
