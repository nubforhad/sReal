<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\BuildingFlat;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BuildingFlatController extends Controller
{
    /**
     * Building scope
     */
    private function buildings()
    {
        $user = auth()->user();

        return Building::query()->when($user->company_id, function ($query) use ($user) {
                $query->where('company_id', $user->company_id);
            })->when($user->branch_id, function ($query) use ($user) {
                $query->where('branch_id', $user->branch_id);
            });
    }

    /**
     * Flat scope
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
     * Display all flats
     */

        public function index()
        {
            $flats = $this->flats()->with(['project', 'building'])->latest()->paginate(15);

            $buildings = $this->buildings()
                ->withCount([
                    'flats',
                    'flats as available_flats_count' => fn ($q) =>
                        $q->where('status', 'available'),

                    'flats as booked_flats_count' => fn ($q) =>
                        $q->where('status', 'booked'),

                    'flats as allocated_flats_count' => fn ($q) =>
                        $q->where('status', 'allocated'),

                    'flats as sold_flats_count' => fn ($q) =>
                        $q->where('status', 'sold'),
                ])->orderBy('building_name')->get();

            return view('admin.building-flats.index', compact(
                'flats',
                'buildings'
            ));
        }



    /**
     * Show create form
     */
    public function create()
    {
        $buildings = $this->buildings()
            ->with('project')
            ->orderBy('building_name')
            ->get();

        return view('admin.building-flats.create', compact('buildings'));
    }

    /**
     * Store new flat
     */


public function store(Request $request)
{
    $validated = $request->validate([
        'building_id' => ['required', 'integer', 'exists:buildings,id'],
        'flat_number' => ['required', 'string', 'max:255'],
        'floor_number' => ['required', 'integer', 'min:0'],
        'flat_type' => ['nullable', 'string', 'max:255'],
        'size_sqft' => ['nullable', 'numeric', 'min:0'],
        'price' => ['nullable', 'numeric', 'min:0'],
        'description' => ['nullable', 'string'],
    ]);

    $flatNumber = trim($validated['flat_number']);

    DB::transaction(function () use ($validated, $flatNumber) {

        // Lock selected building
        $building = $this->buildings()
            ->whereKey($validated['building_id'])
            ->lockForUpdate()
            ->firstOrFail();

        // Current flat count
        $currentFlats = BuildingFlat::where(
            'building_id',
            $building->id
        )->count();

        $totalFlats = (int) $building->total_flats;

        // Stock validation
        if ($totalFlats <= 0 || $currentFlats >= $totalFlats) {
            throw ValidationException::withMessages([
                'building_id' => 'This building has no remaining flat stock.',
            ]);
        }

        // Duplicate flat number validation
        $exists = BuildingFlat::where('building_id', $building->id)
            ->where('flat_number', $flatNumber)
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'flat_number' => 'This flat number already exists in this building.',
            ]);
        }

        // Create flat
        BuildingFlat::create([
            'company_id' => $building->company_id,
            'branch_id' => $building->branch_id,
            'project_id' => $building->project_id,
            'building_id' => $building->id,
            'flat_number' => $flatNumber,
            'floor_number' => $validated['floor_number'],
            'flat_type' => $validated['flat_type'] ?? null,
            'size_sqft' => $validated['size_sqft'] ?? null,
            'price' => $validated['price'] ?? null,
            'status' => 'available',
            'description' => $validated['description'] ?? null,
        ]);
    });

    return redirect()
        ->route('admin.building-flats.index')
        ->with('success', 'Flat created successfully.');
}


    /**
     * Show flat details
     */
    public function show($id)
    {
        $flat = $this->flats()
            ->with(['project', 'building'])
            ->findOrFail($id);

        return view('admin.building-flats.show', compact('flat'));
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $flat = $this->flats()->findOrFail($id);

        return view('admin.building-flats.edit', compact('flat'));
    }

    /**
     * Update flat
     */
    public function update(Request $request, $id)
    {
        $flat = $this->flats()->findOrFail($id);

        $validated = $request->validate([
            'flat_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('building_flats', 'flat_number')
                    ->where('building_id', $flat->building_id)
                    ->ignore($flat->id),
            ],
            'floor_number' => [
                'required',
                'integer',
                'min:0',
            ],
            'flat_type' => [
                'nullable',
                'string',
                'max:255',
            ],
            'size_sqft' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'price' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ]);

        $flat->update($validated);

        return redirect()
            ->route('admin.building-flats.index')
            ->with('success', 'Flat updated successfully.');
    }

    /**
     * Delete flat
     */
    public function destroy($id)
    {
        $flat = $this->flats()->findOrFail($id);

        if ($flat->status !== 'available') {
            return back()->with(
                'error',
                'Only available flats can be deleted.'
            );
        }

        $flat->delete();

        return redirect()
            ->route('admin.building-flats.index')
            ->with('success', 'Flat deleted successfully.');
    }
}
