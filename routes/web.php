<?php

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;

Route::get('/', function (): JsonResponse {
    return response()->json([
        'message' => 'Welcome to the Backend API',
        'version' => '1.0.0',
        'group' => [
            'name' => 'Herd',
            'members' => ['jmanza', 'adoe', 'bsmith']
        ]
    ]);
});
