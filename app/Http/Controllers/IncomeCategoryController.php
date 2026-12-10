<?php

namespace App\Http\Controllers;

use App\Models\IncomeCategory;
use App\Models\Company;
use App\Models\Branch;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IncomeCategoryController extends Controller
{
    public function index()
    {
        $categories = IncomeCategory::with([
            'company',
            'branch',
            'project'
        ])->latest()->paginate(15);

        return view('admin.income-categories.index', compact('categories'));
    }

    public function create()
    {
        $companies = Company::where('status', true)
            ->orderBy('name')
            ->get();

        $branches = Branch::where('status', true)
            ->orderBy('name')
            ->get();

        $projects = Project::orderBy('project_name')->get();

        return view('admin.income-categories.create', compact(
            'companies',
            'branches',
            'projects'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],

            'branch_id' => [
                'required',
                Rule::exists('branches', 'id')
                    ->where('company_id', $request->company_id),
            ],

            'project_id' => [
                'required',
                Rule::exists('projects', 'id')
                    ->where('company_id', $request->company_id)
                    ->where('branch_id', $request->branch_id),
            ],

            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('income_categories', 'name')
                    ->where('company_id', $request->company_id)
                    ->where('branch_id', $request->branch_id)
                    ->where('project_id', $request->project_id),
            ],

            'description' => ['nullable', 'string'],
            'status' => ['required', 'boolean'],
        ]);

        IncomeCategory::create($validated);

        return redirect()
            ->route('admin.income-categories.index')
            ->with('success', 'Income category created successfully.');
    }

    public function edit(string $id)
    {
        $category = IncomeCategory::findOrFail($id);

        $companies = Company::where('status', true)
            ->orderBy('name')
            ->get();

        $branches = Branch::where('status', true)
            ->orderBy('name')
            ->get();

        $projects = Project::orderBy('project_name')->get();

        return view('admin.income-categories.edit', compact(
            'category',
            'companies',
            'branches',
            'projects'
        ));
    }

    public function update(Request $request, string $id)
    {
        $category = IncomeCategory::findOrFail($id);

        $validated = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],

            'branch_id' => [
                'required',
                Rule::exists('branches', 'id')
                    ->where('company_id', $request->company_id),
            ],

            'project_id' => [
                'required',
                Rule::exists('projects', 'id')
                    ->where('company_id', $request->company_id)
                    ->where('branch_id', $request->branch_id),
            ],

            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('income_categories', 'name')
                    ->where('company_id', $request->company_id)
                    ->where('branch_id', $request->branch_id)
                    ->where('project_id', $request->project_id)
                    ->ignore($category->id),
            ],

            'description' => ['nullable', 'string'],
            'status' => ['required', 'boolean'],
        ]);

        $category->update($validated);

        return redirect()
            ->route('admin.income-categories.index')
            ->with('success', 'Income category updated successfully.');
    }

    public function destroy(string $id)
    {
        $category = IncomeCategory::findOrFail($id);

        $category->delete();

        return redirect()
            ->route('admin.income-categories.index')
            ->with('success', 'Income category deleted successfully.');
    }
}
