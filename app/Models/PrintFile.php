<?php

namespace App\Models;

use Database\Factories\PrintFileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploader_id');
    }
}
