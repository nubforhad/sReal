<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\BuildingFlat;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BuildingFlatController extends Controller
{
    /**
     * Building scope
     */
    private function buildings()
    {
        $user = auth()->user();

        return Building::query()
            ->when($user->company_id, function ($query) use ($user) {
                $query->where('company_id', $user->company_id);
            })
            ->when($user->branch_id, function ($query) use ($user) {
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
        $flats = $this->flats()
            ->with(['project', 'building'])
            ->latest()
            ->paginate(15);

        return view('admin.building-flats.index', compact('flats'));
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
            'building_id' => [
                'required',
                'exists:buildings,id',
            ],
            'flat_number' => [
                'required',
                'string',
                'max:255',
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

        $building = $this->buildings()
            ->findOrFail($validated['building_id']);

        $request->validate([
            'flat_number' => [
                Rule::unique('building_flats', 'flat_number')
                    ->where('building_id', $building->id),
            ],
        ]);

        BuildingFlat::create([
            'company_id' => $building->company_id,
            'branch_id' => $building->branch_id,
            'project_id' => $building->project_id,
            'building_id' => $building->id,
            'flat_number' => $validated['flat_number'],
            'floor_number' => $validated['floor_number'],
            'flat_type' => $validated['flat_type'] ?? null,
            'size_sqft' => $validated['size_sqft'] ?? null,
            'price' => $validated['price'] ?? null,
            'status' => 'available',
            'description' => $validated['description'] ?? null,
        ]);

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
