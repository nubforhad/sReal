
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('building_flats', function (Blueprint $table) {
            $table->id();

            // Company, Branch & Project
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();

            // Building
            $table->foreignId('building_id')->constrained()->cascadeOnDelete();

            // Flat Information
            $table->string('flat_number');
            $table->unsignedInteger('floor_number');
            $table->string('flat_type')->nullable();
            $table->decimal('size_sqft', 10, 2)->nullable();
            $table->decimal('price', 15, 2)->nullable();

            // Availability Status
            $table->enum('status', [
                'available',
                'booked',
                'allocated',
                'sold',
            ])->default('available');

            $table->text('description')->nullable();

            $table->timestamps();

            // Prevent duplicate flat number in same building
            $table->unique(
                ['building_id', 'flat_number'],
                'building_flat_unique'
            );

            $table->index(['company_id', 'branch_id', 'project_id']);
            $table->index('status');
            $table->index('floor_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('building_flats');
    }
};
