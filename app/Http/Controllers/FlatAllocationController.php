<?php

namespace App\Http\Controllers;

use App\Models\BuildingFlat;
use App\Models\BuildingClientAssignment;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FlatAllocationController extends Controller
{
    /**
     * Accessible Clients
     */
    private function clients()
    {
        $user = auth()->user();

        return Client::query()
            ->when($user->company_id, function ($query) use ($user) {
                $query->where('company_id', $user->company_id);
            })
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where('branch_id', $user->branch_id);
            });
    }

    /**
     * Accessible Flats
     */
    private function flats()
    {
        $user = auth()->user();

        return BuildingFlat::query()
            ->when($user->company_id, function ($query) use ($user) {
                $query->where('company_id', $user->company_id);
            })
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where('branch_id', $user->branch_id);
            });
    }

    /**
     * Accessible Assignments
     */
    private function assignments()
    {
        $user = auth()->user();

        return BuildingClientAssignment::query()
            ->when($user->company_id, function ($query) use ($user) {
                $query->where('company_id', $user->company_id);
            })
            ->when($user->branch_id, function ($query) use ($user) {
                $query->where('branch_id', $user->branch_id);
            });
    }

    /**
     * Allocation List
     */
    public function index()
    {
        $assignments = $this->assignments()
            ->with([
                'client',
                'building',
                'flat',
                'project',
            ])
            ->latest()
            ->paginate(15);

        $availableFlats = $this->flats()
            ->where('status', 'available')
            ->count();

        $allocatedFlats = $this->flats()
            ->where('status', 'allocated')
            ->count();

        return view(
            'admin.flat-allocations.index',
            compact(
                'assignments',
                'availableFlats',
                'allocatedFlats'
            )
        );
    }

    /**
     * Create Allocation Form
     */
    public function create()
    {
        $clients = $this->clients()
            ->orderBy('name')
            ->get();

        $flats = $this->flats()
            ->with(['building', 'project'])
            ->where('status', 'available')
            ->orderBy('building_id')
            ->orderBy('floor_number')
            ->orderBy('flat_number')
            ->get();

        return view(
            'admin.flat-allocations.create',
            compact('clients', 'flats')
        );
    }

    /**
     * Store Flat Allocation
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => [
                'required',
                'integer',
            ],

            'building_flat_id' => [
                'required',
                'integer',
            ],

            'assigned_at' => [
                'nullable',
                'date',
            ],

            'remarks' => [
                'nullable',
                'string',
            ],
        ]);

        DB::transaction(function () use ($validated) {

            // Lock selected flat to prevent simultaneous allocation.
            $flat = $this->flats()
                ->whereKey($validated['building_flat_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($flat->status !== 'available') {
                throw ValidationException::withMessages([
                    'building_flat_id' =>
                        'This flat is no longer available.',
                ]);
            }

            $client = $this->clients()
                ->whereKey($validated['client_id'])
                ->firstOrFail();

            // Client and Flat must belong to the same project,
            // company and branch.
            if (
                $client->company_id != $flat->company_id ||
                $client->branch_id != $flat->branch_id ||
                $client->project_id != $flat->project_id
            ) {
                throw ValidationException::withMessages([
                    'client_id' =>
                        'Selected client does not belong to this flat project.',
                ]);
            }

            // Double-check that this flat has no assignment.
            $alreadyAssigned = BuildingClientAssignment::where(
                'building_flat_id',
                $flat->id
            )->exists();

            if ($alreadyAssigned) {
                throw ValidationException::withMessages([
                    'building_flat_id' =>
                        'This flat has already been allocated.',
                ]);
            }

            // Create Assignment
            BuildingClientAssignment::create([
                'company_id' => $flat->company_id,
                'branch_id' => $flat->branch_id,
                'project_id' => $flat->project_id,
                'building_id' => $flat->building_id,
                'client_id' => $client->id,
                'building_flat_id' => $flat->id,
                'assigned_at' => $validated['assigned_at']
                    ?? now()->toDateString(),
                'status' => 'active',
                'remarks' => $validated['remarks'] ?? null,
            ]);

            // Update Flat Status
            $flat->update([
                'status' => 'allocated',
            ]);
        });

        return redirect()
            ->route('admin.flat-allocations.index')
            ->with('success', 'Flat allocated successfully.');
    }

    /**
     * Cancel Allocation
     */
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {

            $assignment = $this->assignments()
                ->whereKey($id)
                ->firstOrFail();

            if ($assignment->building_flat_id) {

                $flat = $this->flats()
                    ->whereKey($assignment->building_flat_id)
                    ->lockForUpdate()
                    ->first();

                if ($flat && $flat->status === 'allocated') {
                    $flat->update([
                        'status' => 'available',
                    ]);
                }
            }

            $assignment->delete();
        });

        return redirect()
            ->route('admin.flat-allocations.index')
            ->with('success', 'Flat allocation cancelled successfully.');
    }
}
