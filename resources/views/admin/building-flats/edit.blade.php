
@extends('admin.layouts.app')

@section('content')
<div class="space-y-5 p-4 md:p-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">Edit Flat</h1>
        <p class="mt-1 text-sm text-slate-500">
            Update flat information - {{ $flat->flat_number }}
        </p>
    </div>

    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.building-flats.update', $flat->id) }}"
          method="POST"
          class="space-y-5 rounded-xl border border-slate-200 bg-white p-5">
        @csrf
        @method('PUT')

        <div>
            <h2 class="mb-4 border-b border-slate-100 pb-3 text-base font-semibold text-slate-800">
                Building Information
            </h2>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Building</label>
                    <input type="text"
                           value="{{ $flat->building->building_name ?? '-' }}"
                           readonly
                           class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-600">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Project</label>
                    <input type="text"
                           value="{{ $flat->project->project_name ?? '-' }}"
                           readonly
                           class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-600">
                </div>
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
                    <input type="text" name="flat_number"
                           value="{{ old('flat_number', $flat->flat_number) }}"
                           required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    @error('flat_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">
                        Floor Number <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="floor_number"
                           value="{{ old('floor_number', $flat->floor_number) }}"
                           min="0" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    @error('floor_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Flat Type</label>
                    <input type="text" name="flat_type"
                           value="{{ old('flat_type', $flat->flat_type) }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    @error('flat_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Size (Sqft)</label>
                    <input type="number" name="size_sqft"
                           value="{{ old('size_sqft', $flat->size_sqft) }}"
                           min="0" step="0.01"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    @error('size_sqft')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Flat Price</label>
                    <input type="number" name="price"
                           value="{{ old('price', $flat->price) }}"
                           min="0" step="0.01"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">Description</label>
            <textarea name="description" rows="3"
                      class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">{{ old('description', $flat->description) }}</textarea>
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
                Update Flat
            </button>
        </div>
    </form>
</div>
@endsection
