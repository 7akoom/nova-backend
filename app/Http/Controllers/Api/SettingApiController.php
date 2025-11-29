<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;

class SettingApiController extends Controller
{
    public function index()
    {
        $settings = Setting::all();

        return response()->json([
            'status' => 'success',
            'data' => $settings
        ]);
    }
}
