<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Todo;

class TodoApiController extends Controller
{
    public function index()
    {
        return response()->json(Todo::all());
    }
}