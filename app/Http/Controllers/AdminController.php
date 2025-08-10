<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function equipmentManagement()
    {
        return view('admin.equipment-management');
    }

    public function computerLabs()
    {
        return view('admin.computer-labs');
    }

    public function equipmentReports()
    {
        return view('admin.equipment-reports');
    }
}
