<?php

namespace App\Http\Controllers;

use App\Models\IncomeCategory;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IncomeCategoryController extends Controller
{
    private function categoryQuery()
    {
        $user = auth()->user();

        return IncomeCategory::where('company_id', $user->company_id)
            ->where('branch_id', $user->branch_id);
    }

    private function projectsQuery()
    {
        $user = auth()->user();

        return Project::where('company_id', $user->company_id)
            ->where('branch_id', $user->branch_id);
    }

    public function index()
    {
        $categories = $this->categoryQuery()
            ->with(['company', 'branch', 'project'])
            ->latest()
            ->paginate(15);

        return view('admin.income-categories.index', compact('categories'));
    }

    public function create()
    {
        $projects = $this->projectsQuery()
            ->orderBy('name')
            ->get();

        return view('admin.income-categories.create', compact('projects'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'project_id' => [
                'required',
                Rule::exists('projects', 'id')
                    ->where('company_id', $user->company_id)
                    ->where('branch_id', $user->branch_id),
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('income_categories', 'name')
                    ->where('company_id', $user->company_id)
                    ->where('branch_id', $user->branch_id)
                    ->where('project_id', $request->project_id),
            ],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'boolean'],
        ]);

        IncomeCategory::create([
            'company_id' => $user->company_id,
            'branch_id' => $user->branch_id,
            'project_id' => $validated['project_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.income-categories.index')
            ->with('success', 'Income category created successfully.');
    }

    public function edit(string $id)
    {
        $category = $this->categoryQuery()->findOrFail($id);

        $projects = $this->projectsQuery()
            ->orderBy('name')
            ->get();

        return view(
            'admin.income-categories.edit',
            compact('category', 'projects')
        );
    }

    public function update(Request $request, string $id)
    {
        $user = auth()->user();

        $category = $this->categoryQuery()->findOrFail($id);

        $validated = $request->validate([
            'project_id' => [
                'required',
                Rule::exists('projects', 'id')
                    ->where('company_id', $user->company_id)
                    ->where('branch_id', $user->branch_id),
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('income_categories', 'name')
                    ->where('company_id', $user->company_id)
                    ->where('branch_id', $user->branch_id)
                    ->where('project_id', $request->project_id)
                    ->ignore($category->id),
            ],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'boolean'],
        ]);

        $category->update([
            'project_id' => $validated['project_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.income-categories.index')
            ->with('success', 'Income category updated successfully.');
    }

    public function destroy(string $id)
    {
        $category = $this->categoryQuery()->findOrFail($id);

        $category->delete();

        return redirect()
            ->route('admin.income-categories.index')
            ->with('success', 'Income category deleted successfully.');
    }
}
