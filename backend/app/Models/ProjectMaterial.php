<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectMaterial extends Model
{
    protected $fillable = [
        'name',
    ];

    public function craftProject(): BelongsTo
    {
        return $this->belongsTo(CraftProject::class);
    }
}
