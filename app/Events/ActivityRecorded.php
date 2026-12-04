<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class ActivityRecorded
{
    use Dispatchable;

    public function __construct(
        public string $action,
        public string $subjectType,
        public int $subjectId,
        public string $subjectName,
    ) {}
}
