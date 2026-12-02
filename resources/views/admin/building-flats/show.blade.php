
@extends('admin.layouts.app')

@section('content')
<div class="space-y-5 p-4 md:p-6">

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Flat Details</h1>
            <p class="mt-1 text-sm text-slate-500">Flat {{ $flat->flat_number }}</p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.building-flats.index') }}"
               class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Back
            </a>

            <a href="{{ route('admin.building-flats.edit', $flat->id) }}"
               class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Edit Flat
            </a>
        </div>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">

        <div class="border-b border-slate-200 bg-slate-50 px-5 py-4">
            <h2 class="font-semibold text-slate-800">Building & Project Information</h2>
        </div>

        <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <p class="text-xs text-slate-500">Project Name</p>
                <p class="mt-1 font-medium text-slate-800">{{ $flat->project->project_name ?? '-' }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Building Name</p>
                <p class="mt-1 font-medium text-slate-800">{{ $flat->building->building_name ?? '-' }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Flat Number</p>
                <p class="mt-1 font-medium text-slate-800">{{ $flat->flat_number }}</p>
            </div>
        </div>

        <div class="border-y border-slate-200 bg-slate-50 px-5 py-4">
            <h2 class="font-semibold text-slate-800">Flat Details</h2>
        </div>

        <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-xs text-slate-500">Floor Number</p>
                <p class="mt-1 font-medium text-slate-800">{{ $flat->floor_number }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Flat Type</p>
                <p class="mt-1 font-medium text-slate-800">{{ $flat->flat_type ?? '-' }}</p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Size</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $flat->size_sqft !== null ? $flat->size_sqft . ' Sqft' : '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Price</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $flat->price !== null ? number_format((float) $flat->price, 2) : '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Status</p>
                @php
                    $statusColors = [
                        'available' => 'bg-green-100 text-green-700',
                        'booked' => 'bg-yellow-100 text-yellow-700',
                        'allocated' => 'bg-blue-100 text-blue-700',
                        'sold' => 'bg-red-100 text-red-700',
                    ];
                @endphp

                <span class="mt-1 inline-block rounded-full px-3 py-1 text-xs font-medium {{ $statusColors[$flat->status] ?? 'bg-slate-100 text-slate-700' }}">
                    {{ ucfirst($flat->status) }}
                </span>
            </div>

            <div>
                <p class="text-xs text-slate-500">Created At</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $flat->created_at?->format('d M Y') }}
                </p>
            </div>

            <div class="sm:col-span-2 lg:col-span-3">
                <p class="text-xs text-slate-500">Description</p>
                <p class="mt-1 whitespace-pre-line text-sm text-slate-700">
                    {{ $flat->description ?: 'No description available.' }}
                </p>
            </div>

        </div>
    </div>
</div>
@endsection
