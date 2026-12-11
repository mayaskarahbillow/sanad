<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('admins.view');
        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);
        $q = $data['q'] ?? '';
        $status = $data['status'] ?? '';

        $admins = Admin::with('roles')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($query) use ($q) {
                    $query->where('name', 'like', '%'.$q.'%')
                        ->orWhere('email', 'like', '%'.$q.'%');
                });
            })
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->orderByDesc('super_admin')->orderBy('name')
            ->paginate(15)->withQueryString();

        return view('dashboard.pages.admins.index', compact('admins', 'q', 'status'));
    }

    public function create()
    {
        $this->authorizeManagement('admins.create');
        $admin = new Admin;
        return view('dashboard.pages.admins.create', compact('admin'));
    }

    public function store(Request $request)
    {
        $this->authorizeManagement('admins.create');
        if (is_string($request->input('email'))) {
            $request->merge(['email' => Str::lower(trim($request->input('email')))]);
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:admins,email'],
            'password' => ['required', 'string', 'confirmed', 'max:72', Password::min(12)->mixedCase()->numbers()->symbols()],
        ]);
        $admin = new Admin;
        $admin->fill($data);
        $admin->super_admin = false;
        $admin->status = 'active';
        $admin->save();

        return redirect()->route('dashboard.admins.index')
            ->with('success', __('website.employee_account_created_two_factor_authentication_is_required_at_sign'));
    }

    public function edit(Admin $admin)
    {
        $this->authorizeManagement('admins.update');
        abort_if($admin->super_admin, 403);
        return view('dashboard.pages.admins.edit', compact('admin'));
    }

    public function update(Request $request, Admin $admin)
    {
        $this->authorizeManagement('admins.update');
        abort_if($admin->super_admin, 403);
        // Employee identity and password are not changed through this form.
        $data = $request->validate(['name' => ['required', 'string', 'max:255']]);
        $admin->update($data);

        return redirect()->route('dashboard.admins.index')
            ->with('success', __('website.employee_details_updated'));
    }

    public function updateStatus(Request $request, Admin $admin)
    {
        $this->authorizeManagement('admins.status');
        abort_if($admin->super_admin, 403);
        $data = $request->validate(['status' => ['required', Rule::in(['active', 'inactive'])]]);
        $admin->status = $data['status'];
        if ($admin->status === 'inactive') {
            $admin->setRememberToken(Str::random(60));
        }
        $admin->save();

        return redirect()->route('dashboard.admins.index')
            ->with('success', __('website.employee_status_updated'));
    }

    protected function authorizeManagement(string $ability): void
    {
        abort_unless(auth('admin')->user()?->super_admin, 403);
        Gate::authorize($ability);
    }
}
