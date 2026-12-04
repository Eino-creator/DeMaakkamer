<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Http\Requests\StoreProjectRequest;
use App\Models\Message;
use App\Models\PrintFile;
use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;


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

        Message::create([
            'message' => 'Uw project is geaccepteerd door '.auth()->user()->name,
            'sender_id' => auth()->user()->id,
            'receiver_id' => $project->requester_id,
            'project_id' => $project->id,
            'sent_at' => now(),
        ]);

        return back()->with('success', 'Project geaccepteerd.');
    }

    public function chat(Project $project)
    {
        $messages = Message::with('sender', 'receiver')->where('project_id', $project->id)->get();

        $project = Project::with('requester', 'contractor', 'material')->findOrFail($project->id);

        $print_file = PrintFile::with('project')->where('project_id', $project->id)->get();

        return inertia('ProjectChat')->with([
            'project' => $project,
            'messages' => $messages,
            'print_file' => $print_file,
        ]);
    }

    public function sendMessage(Project $project, StoreMessageRequest $request)
    {
        $validated = $request->validated();

        Message::create([
            'message' => $validated['message'],
            'sender_id' => auth()->user()->id,
            'receiver_id' => $project->requester_id === auth()->user()->id ? $project->contractor_id : $project->requester_id,
            'project_id' => $project->id,
            'sent_at' => now(),
        ]);

        return back()->with('success', 'Bericht verstuurd.');
    }

    public function sendCost(Project $project)
    {

        $validated = request()->validate([
            'cost' => ['required', 'regex:/^\d+([.,]\d{1,2})?$/'],
        ]);

        $validated['cost'] = str_replace(',', '.', $validated['cost']);

        if (! is_numeric($validated['cost'])) {
            return back()->withErrors(['cost' => 'Ongeldige prijs.']);
        }

        $project->update([
            'cost' => $validated['cost'],
        ]);

        Message::create([
            'message' => auth()->user()->name.' heeft een prijsvoorstel gedaan van €'.$validated['cost'],
            'sender_id' => auth()->user()->id,
            'receiver_id' => $project->requester_id,
            'project_id' => $project->id,
            'sent_at' => now(),
        ]);

        return back()->with('success', 'Prijsvoorstel verstuurd.');
    }

    public function acceptCost(Project $project)
    {
        $project->update([
            'cost_accepted' => true,
        ]);

        Message::create([
            'message' => auth()->user()->name.' heeft het prijsvoorstel van €'.$project->cost.' geaccepteerd.',
            'sender_id' => auth()->user()->id,
            'receiver_id' => $project->contractor_id,
            'project_id' => $project->id,
            'sent_at' => now(),
        ]);

        return back()->with('success', 'Prijsvoorstel geaccepteerd.');
    }

    public function uploadFile(Project $project)
    {
        $validated = request()->validate([
            'file' => ['required', File::types(['obj', 'stl', '3mf'])],
        ], [
            'file.required' => 'Selecteer een bestand om te uploaden.',
            'file.types' => 'Het bestand moet van het type OBJ, STL of 3MF zijn.',
        ]);

        $file = $validated['file'];
        $path = $file->store('print_files');

        PrintFile::create([
            'name' => $file->getClientOriginalName(),
            'type' => $file->getClientMimeType(),
            'uploaded_at' => now(),
            'size' => $file->getSize(),
            'path' => $path,
            'project_id' => $project->id,
            'uploader_id' => auth()->user()->id,
        ]);

        return back()->with('success', 'Bestand geüpload.');
    }

    public function downloadFile(Project $project)
    {
        $print_file = PrintFile::with('project')->where('project_id', $project->id)->get();

        return Storage::download($print_file[0]->path, $print_file[0]->name);
    }
}
