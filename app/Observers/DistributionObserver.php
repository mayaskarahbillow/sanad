<?php

namespace App\Observers;

use App\Events\ActivityRecorded;
use App\Models\Distribution;

class DistributionObserver
{
    public function created(Distribution $distribution): void
    {
        ActivityRecorded::dispatch(
            'distribution_created',
            'distribution',
            $distribution->id,
            '#' . $distribution->id
        );
    }

    public function updated(Distribution $distribution): void
    {
        if ($distribution->wasChanged('notes')) {
            ActivityRecorded::dispatch(
                'distribution_updated',
                'distribution',
                $distribution->id,
                '#' . $distribution->id
            );
        }
    }
}