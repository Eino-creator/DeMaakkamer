<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request)
    {
        $validated = $request->validated();

        Project::create([
            'name' => $validated['name'],
            'measurements' => $validated['measurements'],
            'requester_id' => $request->user()->id,
            'material_id' => $validated['material_id'],
        ]);

        return back()->with('success', 'Project aanvraag verstuurd.');
    }

    public function accept(Project $project)
    {

        $project->update([
            'project_accepted' => true,
            'contractor_id' => auth()->user()->id,
        ]);

        return back()->with('success', 'Project geaccepteerd.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        //
    }
}
