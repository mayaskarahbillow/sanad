<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Gate;

class ActivityLogController extends Controller
{
    public function index()
    {
        Gate::authorize('logs.view');
        $logs = ActivityLog::with('admin')->latest('id')->paginate(20);
        return response()->view('dashboard.pages.logs.index', compact('logs'))
            ->header('Cache-Control', 'no-store');
    }
}
