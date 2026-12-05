
@extends('admin.layouts.app')

@section('content')
<div class="space-y-5 p-4 md:p-6">

{{-- Building Wise Flat Stock --}}
<div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">

    @foreach($buildings as $building)

        @php
            $total = (int) ($building->total_flats ?? 0);
            $created = (int) $building->flats_count;
            $remaining = max(0, $total - $created);

            $percentage = $total > 0
                ? min(100, ($created / $total) * 100)
                : 0;
        @endphp

        <div class="rounded-xl border border-slate-200 bg-white p-5">

            <div class="flex items-start justify-between gap-2">
                <div>
                    <h3 class="font-semibold text-slate-800">
                        {{ $building->building_name }}
                    </h3>

                    <p class="mt-1 text-xs text-slate-500">
                        {{ $building->project->project_name ?? '-' }}
                    </p>
                </div>

                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                    {{ number_format($percentage, 0) }}% Created
                </span>
            </div>

            <div class="mt-5 grid grid-cols-3 gap-2 text-center">

                <div class="rounded-lg bg-slate-50 p-3">
                    <p class="text-xs text-slate-500">Total</p>
                    <p class="mt-1 text-2xl font-bold text-slate-800">
                        {{ $total }}
                    </p>
                </div>

                <div class="rounded-lg bg-blue-50 p-3">
                    <p class="text-xs text-blue-600">Created</p>
                    <p class="mt-1 text-2xl font-bold text-blue-700">
                        {{ $created }}
                    </p>
                </div>

                <div class="rounded-lg bg-orange-50 p-3">
                    <p class="text-xs text-orange-600">Remaining</p>
                    <p class="mt-1 text-2xl font-bold text-orange-700">
                        {{ $remaining }}
                    </p>
                </div>

            </div>

            <div class="mt-4">
                <div class="mb-2 flex justify-between text-xs text-slate-500">
                    <span>Flat Creation Progress</span>
                    <span>{{ $created }} / {{ $total }}</span>
                </div>

                <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                    <div
                        class="h-full rounded-full bg-blue-600 transition-all"
                        style="width: {{ $percentage }}%">
                    </div>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-2 border-t border-slate-100 pt-4 text-xs">

                <p class="text-green-700">
                    Available: <strong>{{ $building->available_flats_count }}</strong>
                </p>

                <p class="text-yellow-700">
                    Booked: <strong>{{ $building->booked_flats_count }}</strong>
                </p>

                <p class="text-blue-700">
                    Allocated: <strong>{{ $building->allocated_flats_count }}</strong>
                </p>

                <p class="text-red-700">
                    Sold: <strong>{{ $building->sold_flats_count }}</strong>
                </p>

            </div>

            @if($remaining > 0)
                <p class="mt-3 text-xs font-medium text-green-600">
                    {{ $remaining }} more flat(s) can be created.
                </p>
            @else
                <p class="mt-3 text-xs font-medium text-red-600">
                    Flat stock is full.
                </p>
            @endif

        </div>

    @endforeach

</div>


    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Building Flats</h1>
            <p class="mt-1 text-sm text-slate-500">Manage building flat inventory.</p>
        </div>

        <a href="{{ route('admin.building-flats.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
            + Add New Flat
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-600">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">Flat Number</th>
                        <th class="px-4 py-3">Building</th>
                        <th class="px-4 py-3">Project</th>
                        <th class="px-4 py-3">Floor</th>
                        <th class="px-4 py-3">Size (Sqft)</th>
                        <th class="px-4 py-3">Price</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($flats as $flat)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3">{{ $flats->firstItem() + $loop->index }}</td>

                            <td class="px-4 py-3 font-semibold text-slate-800">
                                {{ $flat->flat_number }}
                            </td>

                            <td class="px-4 py-3">{{ $flat->building->building_name ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $flat->project->project_name ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $flat->floor_number }}</td>
                            <td class="px-4 py-3">{{ $flat->size_sqft ?? '-' }}</td>
                            <td class="px-4 py-3">
                                {{ $flat->price !== null ? number_format((float) $flat->price, 2) : '-' }}
                            </td>

                            <td class="px-4 py-3">
                                @php
                                    $statusColors = [
                                        'available' => 'bg-green-100 text-green-700',
                                        'booked' => 'bg-yellow-100 text-yellow-700',
                                        'allocated' => 'bg-blue-100 text-blue-700',
                                        'sold' => 'bg-red-100 text-red-700',
                                    ];
                                @endphp

                                <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $statusColors[$flat->status] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ ucfirst($flat->status) }}
                                </span>
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.building-flats.show', $flat->id) }}"
                                       class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-200">
                                        View
                                    </a>

                                    <a href="{{ route('admin.building-flats.edit', $flat->id) }}"
                                       class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-100">
                                        Edit
                                    </a>

                                    @if($flat->status === 'available')
                                        <form action="{{ route('admin.building-flats.destroy', $flat->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this flat?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-100">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-10 text-center text-slate-500">
                                No flats found. Please add your first flat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-200 px-4 py-3">
            {{ $flats->links() }}
        </div>
    </div>
</div>
@endsection
