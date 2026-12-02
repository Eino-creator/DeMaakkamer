<?php

namespace App\Http\Controllers;

use App\Models\Material;

class RequesterController extends Controller
{
    public function index()
    {
        $materials = Material::all();
        return inertia('RequesterDashboard')->with(
            'materials', $materials
        );
    }
}
