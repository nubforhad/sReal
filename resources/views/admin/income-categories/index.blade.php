
@extends('admin.layouts.app')

@section('content')
<div class="p-4 md:p-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Income Categories</h1>
            <p class="text-sm text-slate-500 mt-1">Manage project-wise income categories.</p>
        </div>

        <a href="{{ route('admin.income-categories.create') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
            + Add Income Category
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-semibold">#</th>
                        <th class="px-4 py-3 font-semibold">Category Name</th>
                        <th class="px-4 py-3 font-semibold">Project</th>
                        <th class="px-4 py-3 font-semibold">Description</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold text-center">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($categories as $key => $category)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 text-slate-500">
                                {{ $categories->firstItem() + $key }}
                            </td>

                            <td class="px-4 py-3 font-medium text-slate-800">
                                {{ $category->name }}
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                {{ $category->project->name ?? 'N/A' }}
                            </td>

                            <td class="px-4 py-3 text-slate-500 max-w-xs">
                                {{ $category->description ? \Illuminate\Support\Str::limit($category->description, 50) : '—' }}
                            </td>

                            <td class="px-4 py-3">
                                @if($category->status)
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.income-categories.edit', $category->id) }}"
                                       class="px-3 py-1.5 rounded-md bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-medium">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.income-categories.destroy', $category->id) }}"
                                          method="POST" class="delete-category-form">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-md bg-red-50 text-red-700 hover:bg-red-100 text-xs font-medium">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                                No income categories found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($categories->hasPages())
            <div class="px-4 py-4 border-t border-slate-200">
                {{ $categories->links() }}
            </div>
        @endif

    </div>
</div>

<script>
document.querySelectorAll('.delete-category-form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const currentForm = this;

        if (typeof Swal === 'undefined') {
            if (confirm('Are you sure you want to delete this category?')) {
                currentForm.submit();
            }
            return;
        }

        Swal.fire({
            title: 'Delete Income Category?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                currentForm.submit();
            }
        });
    });
});
</script>

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: @json(session('success')),
                timer: 2000,
                showConfirmButton: false
            });
        }
    });
</script>
@endif
@endsection
