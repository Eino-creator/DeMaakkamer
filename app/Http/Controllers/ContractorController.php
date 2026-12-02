<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContractorController extends Controller
{
    public function index()
    {
        return inertia('ContractorDashboard');
    }
}
