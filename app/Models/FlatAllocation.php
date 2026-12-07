<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FlatAllocation extends Model
{
    protected $fillable = [
        'company_id',
        'branch_id',
        'project_id',
        'building_id',
        'building_flat_id',
        'client_id',
        'allocated_at',
        'status',
        'remarks',
    ];

    protected $casts = [
        'allocated_at' => 'date',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function flat(): BelongsTo
    {
        return $this->belongsTo(BuildingFlat::class, 'building_flat_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
