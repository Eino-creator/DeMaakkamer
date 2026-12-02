<?php

namespace App\Http\Controllers;

use App\Models\Project;

class ContractorController extends Controller
{
    public function index()
    {
        $projects = Project::all()->where('contractor_id', null);

        return inertia('ContractorDashboard')->with(
            'projects', $projects
        );
    }

    public function projects()
    {
        $projects = Project::all()->where('contractor_id', auth()->user()->id);

        return inertia('ContractorProjects')->with(
            'projects', $projects
        );
    }
}
