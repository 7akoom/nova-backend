<?php

namespace App\Http\Controllers\Api;

use App\Models\Service;
use App\Http\Controllers\Controller;

class ServiceApiController extends Controller
{
    public function index()
    {
        $services = Service::with('features')->get();

        return response()->json([
            'status' => 'success',
            'data' => $services
        ]);
    }
}
