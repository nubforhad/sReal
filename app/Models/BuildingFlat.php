<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BuildingFlat extends Model
{
    protected $fillable = [
        'company_id',
        'branch_id',
        'project_id',
        'building_id',
        'flat_number',
        'floor_number',
        'flat_type',
        'size_sqft',
        'price',
        'status',
        'description',
    ];

    protected $casts = [
        'floor_number' => 'integer',
        'size_sqft' => 'decimal:2',
        'price' => 'decimal:2',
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

      public function assignment(): HasOne
    {
        return $this->hasOne(
            BuildingClientAssignment::class,
            'building_flat_id'
        );
    }
    public function allocations(): HasMany
    {
        return $this->hasMany(FlatAllocation::class, 'building_flat_id');
    }



}
