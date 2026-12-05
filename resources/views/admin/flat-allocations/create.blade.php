
@extends('admin.layouts.app')

@section('content')
<div class="p-4 md:p-6">
    <div class="max-w-3xl mx-auto">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Allocate Flat</h1>
            <p class="text-sm text-slate-500 mt-1">
                Select a Client and an available Flat
            </p>
        </div>

        @if($errors->any())
            <div class="mb-5 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-xl p-5 md:p-6">

            @if($clients->isEmpty())
                <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800">
                    No clients found in your accessible company/branch.
                </div>
            @endif

            @if($flats->isEmpty())
                <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800">
                    No available flats found. Please add flats or cancel an existing allocation.
                </div>
            @endif

            <form action="{{ route('admin.flat-allocations.store') }}" method="POST">
                @csrf

                <div class="space-y-5">

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Select Client <span class="text-red-500">*</span>
                        </label>

                        <select name="client_id" required
                                class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            <option value="">-- Select Client --</option>

                            @foreach($clients as $client)
                                <option value="{{ $client->id }}"
                                    {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                    {{ $client->name }}
                                    @if($client->client_code)
                                        ({{ $client->client_code }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Select Available Flat <span class="text-red-500">*</span>
                        </label>

                        <select name="building_flat_id" required
                                class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            <option value="">-- Select Flat --</option>

                            @foreach($flats as $flat)
                                <option value="{{ $flat->id }}"
                                    {{ old('building_flat_id') == $flat->id ? 'selected' : '' }}>
                                    {{ $flat->building->building_name ?? 'Building' }}
                                    — Flat {{ $flat->flat_number }}
                                    — Floor {{ $flat->floor_number }}
                                    — {{ $flat->project->project_name ?? 'Project' }}
                                </option>
                            @endforeach
                        </select>

                        <p class="text-xs text-slate-500 mt-2">
                            Only available flats are shown here.
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Allocation Date
                        </label>

                        <input type="date"
                               name="assigned_at"
                               value="{{ old('assigned_at', date('Y-m-d')) }}"
                               class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Remarks
                        </label>

                        <textarea name="remarks"
                                  rows="3"
                                  class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                                  placeholder="Optional remarks">{{ old('remarks') }}</textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-3">
                        <button type="submit"
                                {{ $clients->isEmpty() || $flats->isEmpty() ? 'disabled' : '' }}
                                class="px-5 py-2.5 rounded-lg bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed">
                            Allocate Flat
                        </button>

                        <a href="{{ route('admin.flat-allocations.index') }}"
                           class="px-5 py-2.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-center">
                            Cancel
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>
@endsection
