
@extends('admin.layouts.app')

@section('content')
<div class="p-4 md:p-6">
    <div class="max-w-3xl mx-auto">

        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Add Income Category</h1>
                <p class="text-sm text-slate-500 mt-1">Create a new income category for your project.</p>
            </div>

            <a href="{{ route('admin.income-categories.index') }}"
               class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-medium">
                Back
            </a>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 md:p-6">

            <form action="{{ route('admin.income-categories.store') }}"
                  method="POST" id="incomeCategoryForm">
                @csrf

                <div class="space-y-5">

                   
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">
            Company <span class="text-red-500">*</span>
        </label>

        <select name="company_id" id="company_id" required
            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            <option value="">Select Company</option>
            @foreach($companies as $company)
                <option value="{{ $company->id }}"
                    {{ old('company_id') == $company->id ? 'selected' : '' }}>
                    {{ $company->name }}
                </option>
            @endforeach
        </select>
        @error('company_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">
            Branch <span class="text-red-500">*</span>
        </label>

        <select name="branch_id" id="branch_id" required
            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            <option value="">Select Branch</option>
            @foreach($branches as $branch)
                <option value="{{ $branch->id }}"
                    data-company="{{ $branch->company_id }}"
                    {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                    {{ $branch->name }}
                </option>
            @endforeach
        </select>
        @error('branch_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">
            Project <span class="text-red-500">*</span>
        </label>

        <select name="project_id" id="project_id" required
            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
            <option value="">Select Project</option>
            @foreach($projects as $project)
                <option value="{{ $project->id }}"
                    data-company="{{ $project->company_id }}"
                    data-branch="{{ $project->branch_id }}"
                    {{ old('project_id') == $project->id ? 'selected' : '' }}>
                    {{ $project->project_name }} ({{ $project->project_code }})
                </option>
            @endforeach
        </select>
        @error('project_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

</div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Category Name <span class="text-red-500">*</span>
                        </label>

                        <input type="text" name="name" value="{{ old('name') }}"
                               placeholder="e.g. Rental Income"
                               required maxlength="255"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Description
                        </label>

                        <textarea name="description" rows="4"
                                  placeholder="Write category description..."
                                  class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>

                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Status <span class="text-red-500">*</span>
                        </label>

                        <select name="status" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>Inactive</option>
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
                        Save Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: @json($errors->first())
                });
            }
        });
    </script>
@endif



<script>
document.addEventListener('DOMContentLoaded', function () {
    const company = document.getElementById('company_id');
    const branch = document.getElementById('branch_id');
    const project = document.getElementById('project_id');

    function filterOptions(select, callback, placeholder) {
        const selected = select.value;

        Array.from(select.options).forEach((option, index) => {
            if (index === 0) return;
            option.hidden = !callback(option);
        });

        if (selected && select.selectedOptions[0]?.hidden) {
            select.value = '';
        }
    }

    function updateBranches() {
        filterOptions(branch, option =>
            option.dataset.company === company.value,
            'Select Branch'
        );

        updateProjects();
    }

    function updateProjects() {
        filterOptions(project, option =>
            option.dataset.company === company.value &&
            option.dataset.branch === branch.value,
            'Select Project'
        );
    }

    company.addEventListener('change', updateBranches);
    branch.addEventListener('change', updateProjects);

    updateBranches();
});
</script>

<script>
document.getElementById('incomeCategoryForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const form = this;

    if (typeof Swal === 'undefined') {
        form.submit();
        return;
    }

    Swal.fire({
        title: 'Create Income Category?',
        text: 'Please confirm to save this category.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#2563eb',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, Save'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});
</script>
@endsection
