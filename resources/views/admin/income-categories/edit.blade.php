
@extends('admin.layouts.app')

@section('content')
<div class="p-4 md:p-6">
    <div class="max-w-3xl mx-auto">

        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Edit Income Category</h1>
                <p class="text-sm text-slate-500 mt-1">
                    Update income category information.
                </p>
            </div>

            <a href="{{ route('admin.income-categories.index') }}"
               class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-medium">
                Back
            </a>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 md:p-6">

            <form action="{{ route('admin.income-categories.update', $category->id) }}"
                  method="POST" id="incomeCategoryForm">
                @csrf
                @method('PUT')

                <div class="space-y-5">

                    {{-- Company --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Company <span class="text-red-500">*</span>
                        </label>

                        <select name="company_id" id="company_id" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Company</option>

                            @foreach($companies as $company)
                                <option value="{{ $company->id }}"
                                    {{ old('company_id', $category->company_id) == $company->id ? 'selected' : '' }}>
                                    {{ $company->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('company_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Branch --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Branch <span class="text-red-500">*</span>
                        </label>

                        <select name="branch_id" id="branch_id" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Branch</option>

                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    data-company="{{ $branch->company_id }}"
                                    {{ old('branch_id', $category->branch_id) == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('branch_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Project --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Project <span class="text-red-500">*</span>
                        </label>

                        <select name="project_id" id="project_id" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Project</option>

                            @foreach($projects as $project)
                                <option value="{{ $project->id }}"
                                    data-company="{{ $project->company_id }}"
                                    data-branch="{{ $project->branch_id }}"
                                    {{ old('project_id', $category->project_id) == $project->id ? 'selected' : '' }}>
                                    {{ $project->project_name }} ({{ $project->project_code }})
                                </option>
                            @endforeach
                        </select>

                        @error('project_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Category Name --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Category Name <span class="text-red-500">*</span>
                        </label>

                        <input type="text" name="name"
                            value="{{ old('name', $category->name) }}"
                            required maxlength="255"
                            placeholder="e.g. Rental Income"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">

                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Description
                        </label>

                        <textarea name="description" rows="4"
                            placeholder="Write category description..."
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">{{ old('description', $category->description) }}</textarea>

                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Status <span class="text-red-500">*</span>
                        </label>

                        <select name="status" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="1" {{ old('status', $category->status) == '1' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="0" {{ old('status', $category->status) == '0' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>

                        @error('status')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <a href="{{ route('admin.income-categories.index') }}"
                       class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-600 text-sm font-medium hover:bg-slate-50">
                        Cancel
                    </a>

                    <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                        Update Category
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const company = document.getElementById('company_id');
    const branch = document.getElementById('branch_id');
    const project = document.getElementById('project_id');

    function updateBranches() {
        Array.from(branch.options).forEach((option, index) => {
            if (index === 0) return;

            option.hidden = option.dataset.company !== company.value;
        });

        if (branch.selectedOptions[0]?.hidden) {
            branch.value = '';
        }

        updateProjects();
    }

    function updateProjects() {
        Array.from(project.options).forEach((option, index) => {
            if (index === 0) return;

            option.hidden =
                option.dataset.company !== company.value ||
                option.dataset.branch !== branch.value;
        });

        if (project.selectedOptions[0]?.hidden) {
            project.value = '';
        }
    }

    company.addEventListener('change', updateBranches);
    branch.addEventListener('change', updateProjects);

    updateBranches();

    // SweetAlert confirmation
    document.getElementById('incomeCategoryForm')
        .addEventListener('submit', function (e) {

            e.preventDefault();

            const form = this;

            if (typeof Swal === 'undefined') {
                form.submit();
                return;
            }

            Swal.fire({
                title: 'Update Income Category?',
                text: 'Please confirm to update this category.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, Update'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

    @if($errors->any())
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: @json($errors->first())
            });
        }
    @endif
});
</script>
@endsection
