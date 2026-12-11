<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    private const STATUSES = [
        'pending',
        'active',
        'completed',
        'cancelled',
    ];

    public function index(Request $request)
    {
        Gate::authorize('projects.view');

        $query = Project::with('category');

        if ($request->filled('q')) {
            $search = $request->input('q');

            $query->where(function ($q) use ($search) {
                $q->where('name_ar', 'like', '%' . $search . '%')
                  ->orWhere('name_en', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('project_category_id')) {
            $query->where(
                'project_category_id',
                $request->input('project_category_id')
            );
        }

        $projects = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = ProjectCategory::orderBy('name_ar')->get();
        $statuses = self::STATUSES;

        return view(
            'dashboard.pages.projects.index',
            compact('projects', 'categories', 'statuses')
        );
    }

    public function create()
    {
        Gate::authorize('projects.create');

        $categories = ProjectCategory::orderBy('name_ar')->get();

        return view(
            'dashboard.pages.projects.create',
            compact('categories')
        );
    }

    public function store(Request $request)
    {
        Gate::authorize('projects.create');

        $data = $this->validatedData($request);
        $data['status'] = 'pending';

        Project::create($data);

        return redirect()
            ->route('dashboard.projects.index')
            ->with('success', __('website.project_added_successfully'));
    }

    public function edit(Project $project)
    {
        Gate::authorize('projects.update');

        $categories = ProjectCategory::orderBy('name_ar')->get();

        return view(
            'dashboard.pages.projects.edit',
            compact('project', 'categories')
        );
    }

    public function update(Request $request, Project $project)
    {
        Gate::authorize('projects.update');

        $project->update($this->validatedData($request));

        return redirect()
            ->route('dashboard.projects.index')
            ->with('success', __('website.project_updated_successfully'));
    }

    public function updateStatus(Request $request, Project $project)
    {
        Gate::authorize('projects.status');

        $data = $request->validate([
            'status' => [
                'required',
                Rule::in(self::STATUSES),
            ],
        ]);

        $project->update($data);

        return back()->with(
            'success',
            __('website.project_status_updated_successfully')
        );
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'project_category_id' => [
                'required',
                'integer',
                'exists:project_categories,id',
            ],
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'budget' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999999.99',
            ],
            'start_date' => [
                'nullable',
                'required_with:end_date',
                'date',
            ],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
        ]);
    }
}