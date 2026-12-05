
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flat_allocations', function (Blueprint $table) {
            $table->id();

            // Company / Branch / Project
            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            $table->foreignId('branch_id')
                ->constrained('branches')
                ->cascadeOnDelete();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            // Building / Flat / Client
            $table->foreignId('building_id')
                ->constrained('buildings')
                ->cascadeOnDelete();

            $table->foreignId('building_flat_id')
                ->constrained('building_flats')
                ->cascadeOnDelete();

            $table->foreignId('client_id')
                ->constrained('clients')
                ->cascadeOnDelete();

            // Allocation Information
            $table->date('allocated_at')->nullable();

            $table->enum('status', [
                'active',
                'cancelled',
            ])->default('active');

            $table->text('remarks')->nullable();

            $table->timestamps();

            // One flat can have only one allocation record.
            $table->unique(
                'building_flat_id',
                'flat_allocation_unique'
            );

            // Search indexes
            $table->index(
                ['company_id', 'branch_id', 'project_id'],
                'flat_allocation_scope_index'
            );

            $table->index('building_id');
            $table->index('client_id');
            $table->index('status');
            $table->index('allocated_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flat_allocations');
    }
};
