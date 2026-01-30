<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Concert;

class ConcertController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => Concert::all()
        ]);
    }
}
