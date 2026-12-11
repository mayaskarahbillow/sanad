<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProjectCategoryController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('project_categories.view');

        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $q = $data['q'] ?? '';
        $status = $data['status'] ?? '';

        $categories = ProjectCategory::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($query) use ($q) {
                    $query->where('name_ar', 'like', '%' . $q . '%')
                        ->orWhere('name_en', 'like', '%' . $q . '%');
                });
            })
            ->when($status !== '', function ($query) use ($status) {
                $query->where('is_active', $status === 'active');
            })
            ->orderBy('name_ar')
            ->paginate(15)
            ->withQueryString();

        return view(
            'dashboard.pages.project-categories.index',
            compact('categories', 'q', 'status')
        );
    }

    public function create()
    {
        Gate::authorize('project_categories.create');

        $category = new ProjectCategory;

        return view(
            'dashboard.pages.project-categories.create',
            compact('category')
        );
    }

    public function store(Request $request)
    {
        Gate::authorize('project_categories.create');

        $data = $request->validate([
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['is_active'] = true;

        ProjectCategory::create($data);

        return redirect()
            ->route('dashboard.project-categories.index')
            ->with('success', __('website.project_category_added_successfully'));
    }

    public function edit(ProjectCategory $projectCategory)
    {
        Gate::authorize('project_categories.update');

        $category = $projectCategory;

        return view(
            'dashboard.pages.project-categories.edit',
            compact('category')
        );
    }

    public function update(
        Request $request,
        ProjectCategory $projectCategory
    ) {
        Gate::authorize('project_categories.update');

        $data = $request->validate([
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $projectCategory->update($data);

        return redirect()
            ->route('dashboard.project-categories.index')
            ->with('success', __('website.project_category_updated_successfully'));
    }

    public function updateStatus(
        Request $request,
        ProjectCategory $projectCategory
    ) {
        Gate::authorize('project_categories.status');

        $data = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $projectCategory->update($data);

        return redirect()
            ->route('dashboard.project-categories.index')
            ->with('success', __('website.category_status_updated_successfully'));
    }
}