<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/todos', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'Data Todo berhasil diambil',
        'data' => [
            [
                'id' => 1,
                'title' => 'Belajar Laravel',
                'status' => false
            ],
            [
                'id' => 2,
                'title' => 'Belajar API',
                'status' => true
            ]
        ]
    ]);
});

Route::post('/todos', function (Request $request) {
    return response()->json([
        'status' => 'success',
        'message' => 'Data berhasil ditambahkan',
        'data' => [
            'id' => rand(1, 100),
            'title' => $request->title,
            'status' => $request->status ?? false
        ]
    ]);
});