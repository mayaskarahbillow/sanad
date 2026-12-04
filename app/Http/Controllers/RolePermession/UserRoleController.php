<?php

namespace App\Http\Controllers\RolePermession;

use App\Http\Controllers\Controller;
use App\Events\ActivityRecorded;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Melbedran\RolePermession\Models\Role;

class UserRoleController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeManagement();
        $data = $request->validate(['q' => ['nullable', 'string', 'max:150']]);
        $q = $data['q'] ?? '';
        $users = Admin::with('roles')
            ->where('super_admin', false)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('name', 'like', '%'.$q.'%')
                        ->orWhere('email', 'like', '%'.$q.'%');
                });
            })->orderBy('name')->paginate(15)->withQueryString();
        $roles = Role::orderBy('name')->get();
        return view('dashboard.pages.roles.users', compact('users', 'roles', 'q'));
    }

    public function update(Request $request, Admin $admin)
    {
        $this->authorizeManagement();
        abort_if($admin->super_admin, 403);
        $data = $request->validate([
            'roles' => ['nullable', 'array'],
            'roles.*' => ['integer', 'distinct', 'exists:'.config('role-permession.tables.roles', 'roles').',id'],
        ]);
        DB::transaction(function () use ($admin, $data) {
            $ids = $data['roles'] ?? [];
            if ($ids) {
                $locked = Role::whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get();
                abort_unless($locked->count() === count($ids), 422);
            }
            $changes = $admin->roles()->sync($ids);
            if ($changes['attached'] || $changes['detached'] || $changes['updated']) {
                ActivityRecorded::dispatch('roles_assigned', 'admin', $admin->id, $admin->name);
            }
        });
        return redirect()->route('dashboard.roles.users.index')->with('success', __('تم تحديث أدوار الموظف.'));
    }

    protected function authorizeManagement(): void
    {
        abort_unless(auth('admin')->user()?->super_admin, 403);
        Gate::authorize('roles.assign');
    }
}
