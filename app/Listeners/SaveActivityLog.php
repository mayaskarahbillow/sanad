<?php

namespace App\Listeners;

use App\Events\ActivityRecorded;
use App\Models\ActivityLog;

class SaveActivityLog
{
    public function handle(ActivityRecorded $event): void
    {
        $actorId = null;
        if (request()->is('admin/*') && request()->hasSession()) {
            $actorId = auth('admin')->id();
        }

        ActivityLog::create([
            'admin_id' => $actorId,
            'action' => $event->action,
            'subject_type' => $event->subjectType,
            'subject_id' => $event->subjectId,
            'subject_name' => $event->subjectName,
        ]);
    }
}
