<?php

namespace App\Http\Controllers\RolePermession;

use App\Http\Controllers\Controller;
use App\Events\ActivityRecorded;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Melbedran\RolePermession\Models\Role;
use Melbedran\RolePermession\Support\AbilityManager;

class RoleController extends Controller
{
    public function index()
    {
        Gate::authorize('roles.view');
        $roles = Role::withCount('abilities')->orderBy('name')->paginate(10);
        return view('dashboard.pages.roles.index', compact('roles'));
    }

    public function create(AbilityManager $abilities)
    {
        $this->authorizeManagement('roles.create');
        $grouped = $this->groupAbilities($abilities->catalog());
        $selected = [];
        return view('dashboard.pages.roles.create', compact('grouped', 'selected'));
    }

    public function store(Request $request)
    {
        $this->authorizeManagement('roles.create');
        $data = $this->validated($request);
        DB::transaction(function () use ($data) {
            Role::createWithAbilities($data);
            $role = Role::where('name', $data['name'])->firstOrFail();
            ActivityRecorded::dispatch('role_created', 'role', $role->id, $role->name);
        });
        return redirect()->route('dashboard.roles.index')->with('success', __('تم إنشاء الدور بنجاح.'));
    }

    public function edit(Role $role, AbilityManager $abilities)
    {
        $this->authorizeManagement('roles.update');
        $selected = $role->abilities()->pluck('type', 'ability')->all();
        $grouped = $this->groupAbilities($abilities->catalog());
        return view('dashboard.pages.roles.edit', compact('role', 'selected', 'grouped'));
    }

    public function update(Request $request, Role $role)
    {
        $this->authorizeManagement('roles.update');
        $data = $this->validated($request, $role);
        DB::transaction(function () use ($role, $data) {
            $role->updateWithAbilities($data);
            $role->refresh();
            ActivityRecorded::dispatch('role_updated', 'role', $role->id, $role->name);
        });
        return redirect()->route('dashboard.roles.index')->with('success', __('تم تعديل الدور بنجاح.'));
    }

    public function destroy(Role $role)
    {
        $this->authorizeManagement('roles.delete');
        $deleted = DB::transaction(function () use ($role) {
            $locked = Role::query()->lockForUpdate()->findOrFail($role->getKey());
            if (DB::table(config('role-permession.tables.role_user', 'role_user'))
                ->where('role_id', $locked->getKey())->exists()) {
                return false;
            }
            $locked->abilities()->delete();
            $locked->delete();
            ActivityRecorded::dispatch('role_deleted', 'role', $locked->id, $locked->name);
            return true;
        });
        if (!$deleted) {
            return back()->withErrors(['role' => __('أزيلي ارتباطات الدور بالحسابات قبل حذفه.')]);
        }
        return redirect()->route('dashboard.roles.index')->with('success', __('تم حذف الدور بنجاح.'));
    }

    protected function validated(Request $request, ?Role $role = null): array
    {
        $unique = Rule::unique(config('role-permession.tables.roles', 'roles'), 'name');
        if ($role) {
            $unique->ignore($role->getKey());
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', $unique],
            'abilities' => ['nullable', 'array'],
            'abilities.*' => ['in:allow,deny,inherit'],
        ]);
        $abilities = [];
        foreach (config('role-permession.abilities', []) as $code => $label) {
            $abilities[$code] = $data['abilities'][$code] ?? 'inherit';
        }
        return ['name' => $data['name'], 'abilities' => $abilities];
    }

    protected function groupAbilities(array $catalog): array
    {
        $grouped = [];
        foreach ($catalog as $code => $label) {
            $grouped[str($code)->before('.')->toString()][$code] = $label;
        }
        return $grouped;
    }

    protected function authorizeManagement(string $ability): void
    {
        abort_unless(auth('admin')->user()?->super_admin, 403);
        Gate::authorize($ability);
    }
}
