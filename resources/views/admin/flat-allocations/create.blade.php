
@extends('admin.layouts.app')

@section('content')
<div class="p-4 md:p-6">
    <div class="max-w-3xl mx-auto">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Allocate Flat</h1>
            <p class="text-sm text-slate-500 mt-1">
                Select a Client to view available flats from their project.
            </p>
        </div>

       @if($errors->any())
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        title: 'Validation Error!',
                        html: @json(implode('<br>', $errors->all())),
                        icon: 'error',
                        confirmButtonColor: '#dc2626'
                    });
                });
            </script>
        @endif

        <div class="bg-white border border-slate-200 rounded-xl p-5 md:p-6">

            @if($clients->isEmpty())
                <div class="mb-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800">
                    No clients found in your accessible company/branch.
                </div>
            @endif

            @if($flats->isEmpty())
                <div class="mb-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800">
                    No available flats found.
                </div>
            @endif

            <form action="{{ route('admin.flat-allocations.store') }}" method="POST"   >
                @csrf

                <div class="space-y-5">

                    {{-- Select Client --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Select Client <span class="text-red-500">*</span>
                        </label>

                        <select
                            name="client_id"
                            id="client_id"
                            required
                            class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                        >
                            <option value="">-- Select Client --</option>

                            @foreach($clients as $client)
                                <option
                                    value="{{ $client->id }}"
                                    data-project-id="{{ $client->project_id }}"
                                    {{ old('client_id') == $client->id ? 'selected' : '' }}
                                >
                                    {{ $client->name }}
                                    @if($client->client_code)
                                        ({{ $client->client_code }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Selected Project Information --}}
                    <div id="projectInfo"
                         class="hidden p-3 rounded-lg bg-blue-50 border border-blue-200">
                        <p class="text-sm text-blue-700">
                            Selected Client's Project:
                            <strong id="projectName"></strong>
                        </p>
                    </div>

                    {{-- Select Flat --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Select Available Flat <span class="text-red-500">*</span>
                        </label>

                        <select
                            name="building_flat_id"
                            id="building_flat_id"
                            required
                            disabled
                            class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 disabled:bg-slate-100 disabled:cursor-not-allowed"
                        >
                            <option value="">-- Select Client First --</option>

                            @foreach($flats as $flat)
                                <option
                                    value="{{ $flat->id }}"
                                    data-project-id="{{ $flat->project_id }}"
                                    data-project-name="{{ $flat->project->project_name ?? $flat->project->name ?? 'Project' }}"
                                    {{ old('building_flat_id') == $flat->id ? 'selected' : '' }}
                                >
                                    {{ $flat->building->building_name ?? 'Building' }}
                                    — Flat {{ $flat->flat_number }}
                                    — Floor {{ $flat->floor_number }}
                                    — {{ $flat->project->project_name ?? $flat->project->name ?? 'Project' }}
                                </option>
                            @endforeach
                        </select>

                        <p id="flatMessage" class="text-xs text-slate-500 mt-2">
                            Please select a client first.
                        </p>
                    </div>

                    {{-- Allocation Date --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Allocation Date
                        </label>

                        <input
                            type="date"
                            name="allocated_at"
                            value="{{ old('allocated_at', date('Y-m-d')) }}"
                            class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                        >
                    </div>

                    {{-- Remarks --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Remarks
                        </label>

                        <textarea
                            name="remarks"
                            rows="3"
                            class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                            placeholder="Optional remarks"
                        >{{ old('remarks') }}</textarea>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex flex-col sm:flex-row gap-3 pt-3">

                        <button
                            type="submit"
                            id="submitBtn"
                            disabled
                            class="px-5 py-2.5 rounded-lg bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            Allocate Flat
                        </button>

                        <a
                            href="{{ route('admin.flat-allocations.index') }}"
                            class="px-5 py-2.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-center"
                        >
                            Cancel
                        </a>

                    </div>

                </div>
            </form>
        </div>
    </div>
</div>

<script>
    
document.addEventListener('DOMContentLoaded', function () {

    const clientSelect = document.getElementById('client_id');
    const flatSelect = document.getElementById('building_flat_id');

    const projectInfo = document.getElementById('projectInfo');
    const projectName = document.getElementById('projectName');

    const flatMessage = document.getElementById('flatMessage');
    const submitBtn = document.getElementById('submitBtn');

    // Store all available flat options.
    const allFlatOptions = Array.from(flatSelect.options)
        .filter(option => option.value !== '')
        .map(option => option.cloneNode(true));

    function filterFlats() {

        const selectedClient = clientSelect.options[clientSelect.selectedIndex];

        const selectedProjectId = selectedClient
            ? selectedClient.dataset.projectId
            : '';

        // Reset flat dropdown.
        flatSelect.innerHTML = '';

        const defaultOption = document.createElement('option');
        defaultOption.value = '';

        if (!selectedProjectId) {

            defaultOption.textContent = '-- Select Client First --';

            flatSelect.appendChild(defaultOption);
            flatSelect.disabled = true;

            projectInfo.classList.add('hidden');

            flatMessage.textContent = 'Please select a client first.';
            submitBtn.disabled = true;

            return;
        }

        // Filter flats by selected client's project.
        const matchingFlats = allFlatOptions.filter(option => {
            return option.dataset.projectId === selectedProjectId;
        });

        defaultOption.textContent = '-- Select Flat --';
        flatSelect.appendChild(defaultOption);

        matchingFlats.forEach(option => {
            flatSelect.appendChild(option.cloneNode(true));
        });

        flatSelect.disabled = matchingFlats.length === 0;

        // Show project information.
        const selectedClientProjectName =
            matchingFlats.length > 0
                ? matchingFlats[0].dataset.projectName
                : 'Selected Project';

        projectName.textContent = selectedClientProjectName;
        projectInfo.classList.remove('hidden');

        if (matchingFlats.length > 0) {

            flatMessage.textContent =
                matchingFlats.length + ' available flat(s) found in this project.';

        } else {

            flatMessage.textContent =
                'No available flats found for this client\'s project.';
        }

        // Enable submit only when a flat is selected.
        submitBtn.disabled = true;
    }

    // Client change event.
    clientSelect.addEventListener('change', filterFlats);

    // Flat change event.
    flatSelect.addEventListener('change', function () {
        submitBtn.disabled = !flatSelect.value;
    });

    // Initial load (also handles validation old input).
    filterFlats();

    // Restore previously selected flat after validation error.
    const oldFlatId = @json(old('building_flat_id'));

    if (oldFlatId) {
        const oldFlatOption = Array.from(flatSelect.options)
            .find(option => option.value === String(oldFlatId));

        if (oldFlatOption) {
            flatSelect.value = oldFlatId;
            submitBtn.disabled = false;
        }
    }

});
</script>


<script>
    // Allocate Flat Confirmation
const allocationForm = document.getElementById('allocateFlatForm');

allocationForm.addEventListener('submit', function (e) {
    e.preventDefault();

    if (!clientSelect.value || !flatSelect.value) {
        Swal.fire({
            title: 'Required!',
            text: 'Please select a client and an available flat.',
            icon: 'warning',
            confirmButtonColor: '#2563eb'
        });

        return;
    }

    Swal.fire({
        title: 'Confirm Allocation?',
        text: 'Are you sure you want to allocate this flat to the selected client?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#2563eb',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, Allocate!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            allocationForm.submit();
        }
    });
});
</script>

@endsection
