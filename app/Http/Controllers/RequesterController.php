<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Project;

class RequesterController extends Controller
{
    public function index()
    {
        $materials = Material::all();

        $projects = Project::with('material')->where('requester_id', auth()->id())->get();

        return inertia('RequesterDashboard')->with([
            'materials' => $materials,
            'projects' => $projects,
        ]);
    }
}
