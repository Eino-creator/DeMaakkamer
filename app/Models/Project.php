<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;
    protected $fillable
        = [
            'name',
            'measurements',
            'material_id',
            'requester_id',
            'contractor_id',
            'cost',
            'cost_accepted',
            'project_accepted',
        ];

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function contractor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'contractor_id');
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class, 'material_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'project_id');
    }

    public function printFiles(): HasMany
    {
        return $this->hasMany(PrintFile::class, 'project_id');
    }
}
