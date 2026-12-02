<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ContractorController extends Controller
{
    public function index()
    {
        $projects = Project::all();

        return inertia('ContractorDashboard')->with(
            'projects', $projects
        );
    }
}
