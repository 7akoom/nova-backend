<?php

namespace App\Http\Controllers\Api;

use App\Models\Client;
use App\Http\Controllers\Controller;

class ClientApiController extends Controller
{
    public function index()
    {
        $clients = Client::all();

        return response()->json([
            'status' => 'success',
            'data' => $clients
        ]);
    }
}
