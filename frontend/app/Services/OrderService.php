<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OrderService
{
    public function create($data)
    {
        return Http::post('http://localhost:3002/orders', $data)->json();
    }
}
