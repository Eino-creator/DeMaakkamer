<?php

namespace App\Models;

use Database\Factories\PrintFileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrintFile extends Model
{
    /** @use HasFactory<PrintFileFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'size',
        'path',
        'uploader_id',
        'project_id',
        'uploaded_at',
    ];
}
