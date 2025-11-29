<?php

namespace App\Http\Controllers\Api;

use App\Models\Employee;
use App\Http\Controllers\Controller;

class EmployeeApiController extends Controller
{
    public function index()
    {
        $employees = Employee::all();

        return response()->json([
            'status' => 'success',
            'data' => $employees
        ]);
    }
}
