<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function generateInvoice(Project $project)
    {
        abort_unless($project->cost_accepted && $project->cost !== null, 403);

        $project->load(['requester', 'contractor', 'material']);

        $data = [
            'title' => 'Factuur - '.$project->name,
            'invoice_number' => 'INV-'.$project->id.'-'.now()->format('Ymd'),
            'date' => now()->format('d-m-Y'),
            'project' => $project,
            'requester' => $project->requester,
            'contractor' => $project->contractor,
            'material' => $project->material,
            'measurements' => $project->measurements,
            'cost' => $project->cost,
        ];

        $pdf = Pdf::loadView('invoice', $data);

        return $pdf->download('factuur-'.$project->id.'.pdf');
    }
}
