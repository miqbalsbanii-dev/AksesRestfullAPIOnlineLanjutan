<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'app' => 'Kitchen-Synch RESTful API — Modul 12 (Full CRUD User & Menu)',
        'framework' => 'Laravel '.app()->version(),
        'api_base_url' => url('/api'),
        'endpoints' => [
            'GET /api/login?email=...&password=...',
            'GET /api/users',
            'POST /api/users',
            'PUT /api/users',
            'PUT /api/users/photo (multipart)',
            'DELETE /api/users/{id}',
            'GET /api/services',
            'GET /api/userServices/{id}',
            'POST /api/services (multipart)',
            'PUT /api/services (multipart)',
            'PUT /api/services/{id} (form-urlencoded)',
            'DELETE /api/services/{id}',
        ],
        'error' => false,
    ]);
});
