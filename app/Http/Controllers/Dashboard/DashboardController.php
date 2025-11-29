<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Client;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Employee;
use App\Http\Controllers\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $employees = Employee::select('id')->count();
        $clients = Client::select('id')->count();
        $services = Service::select('id')->count();
        $setting = Setting::first();
        $admins = User::select('id')->count();
        return view('Home.home', compact(['employees', 'clients', 'services', 'setting', 'admins']));
    }
}
