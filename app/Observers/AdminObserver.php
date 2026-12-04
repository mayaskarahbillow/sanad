<?php

namespace App\Observers;

use App\Events\ActivityRecorded;
use App\Models\Admin;

class AdminObserver
{
    public function created(Admin $admin): void
    {
        ActivityRecorded::dispatch('admin_created', 'admin', $admin->id, $admin->name);
    }

    public function updated(Admin $admin): void
    {
        if ($admin->wasChanged('name')) {
            ActivityRecorded::dispatch('admin_updated', 'admin', $admin->id, $admin->name);
        }
        if ($admin->wasChanged('status')) {
            $action = $admin->status === 'active' ? 'admin_activated' : 'admin_deactivated';
            ActivityRecorded::dispatch($action, 'admin', $admin->id, $admin->name);
        }
    }
}
