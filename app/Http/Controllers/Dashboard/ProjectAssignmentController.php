<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ProjectAssignmentController extends Controller
{
    public function index(Project $project)
    {
        Gate::authorize('projects.assignments.view');

        $assignedAdmins = $project->admins()
            ->orderBy('name')
            ->get();

        $availableAdmins = Admin::where('status', 'active')
            ->whereNotIn('id', $assignedAdmins->pluck('id'))
            ->orderBy('name')
            ->get();

        return view(
            'dashboard.pages.projects.assignments',
            compact(
                'project',
                'assignedAdmins',
                'availableAdmins'
            )
        );
    }

    public function store(Request $request, Project $project)
    {
        Gate::authorize('projects.assignments.create');

        $data = $request->validate([
            'admin_ids' => ['required', 'array', 'min:1'],
            'admin_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('admins', 'id')
                    ->where('status', 'active'),
            ],
        ]);

        $project->admins()->syncWithoutDetaching(
            $data['admin_ids']
        );

        return back()->with(
            'success',
            __('website.employees_assigned_to_the_project_successfully')
        );
    }

    public function destroy(Project $project, Admin $admin)
    {
        Gate::authorize('projects.assignments.delete');

        $removed = $project->admins()->detach($admin->id);

        if (!$removed) {
            abort(404);
        }

        return back()->with(
            'success',
            __('website.employee_unassigned_successfully')
        );
    }
}