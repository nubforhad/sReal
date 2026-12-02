
@extends('admin.layouts.app')

@section('content')
<div class="space-y-5 p-4 md:p-6">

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
