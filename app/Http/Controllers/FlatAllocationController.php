<?php

namespace App\Http\Controllers;

use App\Models\BuildingFlat;
use App\Models\Client;
use App\Models\FlatAllocation;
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
     * Accessible Flat Allocations
     */
    private function allocations()
    {
        $user = auth()->user();

        return FlatAllocation::query()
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
        $assignments = $this->allocations()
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

        return view( 'admin.flat-allocations.create', compact('clients', 'flats'));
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
            'allocated_at' => [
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
            $flat = $this->flats()->whereKey($validated['building_flat_id'])->lockForUpdate()->firstOrFail();
            // Only available flats can be allocated.
            if ($flat->status !== 'available') {
                throw ValidationException::withMessages([
                    'building_flat_id' =>
                        'This flat is no longer available.',
                ]);
            }
            // Get accessible client.
            $client = $this->clients()->whereKey($validated['client_id'])->firstOrFail();

            // Client and Flat must belong to the same scope.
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

            // Check active allocation for this flat.
            $alreadyAllocated = FlatAllocation::query()->where('building_flat_id', $flat->id)->where('status', 'active')->exists();

            if ($alreadyAllocated) {
                throw ValidationException::withMessages([
                    'building_flat_id' =>
                        'This flat has already been allocated.',
                ]);
            }

            // Create new allocation history.
            FlatAllocation::create([
                'company_id' => $flat->company_id,
                'branch_id' => $flat->branch_id,
                'project_id' => $flat->project_id,
                'building_id' => $flat->building_id,
                'building_flat_id' => $flat->id,
                'client_id' => $client->id,
                'allocated_at' => $validated['allocated_at']
                    ?? now()->toDateString(),
                'status' => 'active',
                'remarks' => $validated['remarks'] ?? null,
            ]);

            // Update flat status.
            $flat->update([
                'status' => 'allocated',
            ]);
        });

        return redirect()
            ->route('admin.flat-allocations.index')
            ->with('success', 'Flat allocated successfully.');
    }

    /**
     * Cancel Flat Allocation
     */
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {

            $allocation = $this->allocations()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($allocation->status !== 'active') {
                throw ValidationException::withMessages([
                    'allocation' => 'This allocation is already cancelled.',
                ]);
            }

            // Lock related flat.
            $flat = $this->flats()
                ->whereKey($allocation->building_flat_id)
                ->lockForUpdate()
                ->first();

            // Cancel allocation but preserve history.
            $allocation->update([
                'status' => 'cancelled',
            ]);

            // Make flat available again.
            if ($flat && $flat->status === 'allocated') {
                $flat->update([
                    'status' => 'available',
                ]);
            }
        });

        return redirect()->route('admin.flat-allocations.index')->with('success', 'Flat allocation cancelled successfully.');
    }

    public function delete($id)
    {
        DB::transaction(function () use ($id) {

            $allocation = $this->allocations()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Lock related flat.
            $flat = $this->flats()
                ->whereKey($allocation->building_flat_id)
                ->lockForUpdate()
                ->first();

            // If allocation is active, release the flat.
            if (
                $allocation->status === 'active' &&
                $flat &&
                $flat->status === 'allocated'
            ) {
                $flat->update([
                    'status' => 'available',
                ]);
            }

            // Permanently delete allocation record.
            $allocation->delete();
        });

        return redirect()
            ->route('admin.flat-allocations.index')
            ->with('success', 'Allocation deleted and flat released successfully.');
    }

}
