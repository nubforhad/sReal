
@extends('admin.layouts.app')

@section('content')
<div class="space-y-5 p-4 md:p-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">Add New Flat</h1>
        <p class="mt-1 text-sm text-slate-500">Create a new flat under a building.</p>
    </div>

    <div class="mb-4 rounded-lg border border-blue-200 bg-blue-50 p-4">
        <p class="text-sm font-medium text-blue-800">
            Select a building to check its remaining flat stock.
        </p>
        <p class="mt-1 text-xs text-blue-600">
            You cannot create more flats than the building's total flat capacity.
        </p>
    </div>
    {{-- Building Flat Stock Summary --}}

    {{-- <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

        @foreach($buildings as $building)
            @php
                $total = (int) ($building->total_flats ?? 0);
                $created = (int) $building->flats_count;
                $remaining = max(0, $total - $created);
            @endphp
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <h3 class="font-semibold text-slate-800">
                    {{ $building->building_name }}
                </h3>
                <p class="mt-1 text-xs text-slate-500">
                    {{ $building->project->project_name ?? '-' }}
                </p>
                <div class="mt-4 grid grid-cols-2 gap-3">
                    <div>
                        <p class="text-xs text-slate-500">Total Flats</p>
                        <p class="text-xl font-bold text-slate-800">
                            {{ $total }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Created</p>
                        <p class="text-xl font-bold text-blue-600">
                            {{ $created }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Remaining</p>
                        <p class="text-xl font-bold text-orange-600">
                            {{ $remaining }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Available</p>
                        <p class="text-xl font-bold text-green-600">
                            {{ $building->available_flats_count }}
                        </p>
                    </div>
                </div>
                <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100">
                    <div
                        class="h-full rounded-full bg-blue-600"
                        style="width: {{ $total > 0 ? min(100, ($created / $total) * 100) : 0 }}%">
                    </div>
                </div>
                <p class="mt-2 text-xs text-slate-500">
                    Booked: {{ $building->booked_flats_count }}
                    | Sold: {{ $building->sold_flats_count }}
                </p>
            </div>

        @endforeach

    </div> --}}
    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.building-flats.store') }}" method="POST"  class="space-y-5 rounded-xl border border-slate-200 bg-white p-5">
        @csrf
        <div>
            <h2 class="mb-4 border-b border-slate-100 pb-3 text-base font-semibold text-slate-800">
                Building Information
            </h2>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">
                    Select Building <span class="text-red-500">*</span>
                </label>
                <select name="building_id" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Select Building</option>
                    @foreach($buildings as $building)
                        <option value="{{ $building->id }}"
                            {{ old('building_id') == $building->id ? 'selected' : '' }}>
                            {{ $building->building_name }}
                            - {{ $building->project->project_name ?? 'No Project' }}
                        </option>
                    @endforeach
                </select>
                @error('building_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <h2 class="mb-4 border-b border-slate-100 pb-3 text-base font-semibold text-slate-800">
                Flat Information
            </h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">
                        Flat Number <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="flat_number" value="{{ old('flat_number') }}" placeholder="Example: A-101" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    @error('flat_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">
                        Floor Number <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="floor_number"
                           value="{{ old('floor_number') }}"
                           min="0" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    @error('floor_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Flat Type</label>
                    <input type="text" name="flat_type"
                           value="{{ old('flat_type') }}"
                           placeholder="Example: Residential"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    @error('flat_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Size (Sqft)</label>
                    <input type="number" name="size_sqft"
                           value="{{ old('size_sqft') }}"
                           min="0" step="0.01"
                           placeholder="1200"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    @error('size_sqft')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Flat Price</label>
                    <input type="number" name="price"
                           value="{{ old('price') }}"
                           min="0" step="0.01"
                           placeholder="Enter price"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">Description</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm" placeholder="Additional flat information">{{ old('description') }}</textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.building-flats.index') }}"
               class="rounded-lg border border-slate-300 px-5 py-2.5 text-center text-sm font-medium text-slate-700 hover:bg-slate-50">
                Cancel
            </a>
            <button type="submit"
                    class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                Save Flat
            </button>
        </div>
    </form>
</div>
@endsection
