<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\AidRequest;
use App\Models\Beneficiary;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AidRequestController extends Controller
{
    public function projects()
    {
        $projects = Project::where('status', 'active')
            ->latest()
            ->paginate(10);

        return view('user.services', [
            'page' => 'projects',
            'projects' => $projects,
        ]);
    }

    public function index()
    {
        $aidRequests = auth('web')->user()
            ->aidRequests()
            ->with('project')
            ->latest()
            ->paginate(10);

        return view('user.services', [
            'page' => 'requests',
            'aidRequests' => $aidRequests,
        ]);
    }

    public function create()
    {
        $beneficiary = auth('web')->user()->beneficiary;

        $projects = Project::where('status', 'active')
            ->orderBy('name_ar')
            ->get();

        return view('user.services', [
            'page' => 'apply',
            'beneficiary' => $beneficiary,
            'projects' => $projects,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'project_id' => [
                'required',
                'integer',
                Rule::exists('projects', 'id')
                    ->where('status', 'active'),
            ],
            'title' => [
                'required', 'string', 'max:255',
            ],
            'description' => [
                'required', 'string', 'max:5000',
            ],
        ]);

        $userId = auth('web')->id();

        DB::transaction(function () use ($data, $userId) {
            $beneficiary = Beneficiary::where('user_id', $userId)
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();

            abort_unless($beneficiary, 403);

            $project = Project::where('status', 'active')
                ->lockForUpdate()
                ->findOrFail($data['project_id']);

            AidRequest::create([
                'beneficiary_id' => $beneficiary->id,
                'project_id' => $project->id,
                'submitted_by_user_id' => $userId,
                'created_by' => null,
                'title' => $data['title'],
                'description' => $data['description'],
                'request_date' => today(),
                'priority' => 'normal',
                'status' => 'pending',
            ]);
        }, 3);

        return redirect()
            ->route('user.aid-requests.index')
            ->with('success', __('portal.sent'));
    }
}