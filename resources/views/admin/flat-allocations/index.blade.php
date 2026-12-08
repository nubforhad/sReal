
@extends('admin.layouts.app')

@section('content')
 

<div class="p-4 md:p-6 space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Flat Allocation</h1>
            <p class="text-sm text-slate-500 mt-1">Client অনুযায়ী Flat বরাদ্দ পরিচালনা করুন</p>
        </div>

        <a href="{{ route('admin.flat-allocations.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            + Allocate New Flat
        </a>
    </div>

    @if(session('success'))
        <div class="p-3 rounded-lg bg-green-50 text-green-700 border border-green-200">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-3 rounded-lg bg-red-50 text-red-700 border border-red-200">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-3 rounded-lg bg-red-50 text-red-700 border border-red-200">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-sm text-slate-500">Available Flats</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">
                {{ $availableFlats }}
            </h2>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <p class="text-sm text-slate-500">Allocated Flats</p>
            <h2 class="text-3xl font-bold text-blue-600 mt-2">
                {{ $allocatedFlats }}
            </h2>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="p-4 border-b border-slate-200">
            <h2 class="font-semibold text-slate-800">Allocation History</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">Client</th>
                        <th class="px-4 py-3">Project</th>
                        <th class="px-4 py-3">Building</th>
                        <th class="px-4 py-3">Flat</th>
                        <th class="px-4 py-3">Floor</th>
                        <th class="px-4 py-3">Assigned Date</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($assignments as $key => $assignment)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3">
                                {{ $assignments->firstItem() + $key }}
                            </td>

                            <td class="px-4 py-3 font-medium text-slate-800">
                                {{ $assignment->client->name ?? 'N/A' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $assignment->project->project_name ?? 'N/A' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $assignment->building->building_name ?? 'N/A' }}
                            </td>

                            <td class="px-4 py-3 font-semibold">
                                {{ $assignment->flat->flat_number ?? 'No Flat' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $assignment->flat->floor_number ?? '—' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $assignment->assigned_at?->format('d M Y') ?? '—' }}
                            </td>

                            <td class="px-4 py-3">
                                @if($assignment->status === 'active' && $assignment->building_flat_id)
                                    <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                        Allocated
                                    </span>
                                @elseif($assignment->status === 'active')
                                    <span class="px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-700">
                                        Active
                                    </span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs bg-slate-100 text-slate-600">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">

                                    {{-- Cancel Allocation --}}
                                    @if($assignment->status === 'active')
                                        <form
                                            action="{{ route('admin.flat-allocations.destroy', $assignment->id) }}"
                                            method="POST" class="cancel-allocation-form" >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-yellow-50 text-yellow-700 hover:bg-yellow-100"
                                            >
                                                Cancel
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Delete Allocation --}}
                                    <form
                                        action="{{ route('admin.flat-allocations.delete', $assignment->id) }}"
                                        method="POST"
                                        class="delete-allocation-form"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="px-3 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100"
                                        >
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-10 text-center text-slate-500">
                                No allocation records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200">
            {{ $assignments->links() }}
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Cancel Confirmation
        document.querySelectorAll('.cancel-allocation-form').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Are you sure?',
                    text: 'This flat will become available again.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d97706',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Yes, cancel it!',
                    cancelButtonText: 'No, keep it'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Delete Confirmation
        document.querySelectorAll('.delete-allocation-form').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Are you sure?',
                    text: 'This allocation history will be permanently deleted.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

    });
</script>

@endsection
