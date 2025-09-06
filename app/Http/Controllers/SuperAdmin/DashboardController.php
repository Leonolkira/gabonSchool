<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ecole;
use App\Http\Requests\EcoleRequest;

class DashboardController extends Controller
{
    public function index()
    {
        return view('superAdmin.dashboard');
    }
    public function list()
    {
        return view('superAdmin.dashboard.lists');
    }
    
    
    public function preskoolDashboard()
    {
        // Le Super Admin accède au dashboard style PreSkool
        return view('student.dashboard');
    }
}