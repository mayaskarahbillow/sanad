<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AidRequest;
use App\Models\Beneficiary;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AidRequestController extends Controller
{
    private const STATUSES = [
        'pending',
        'approved',
        'rejected',
    ];

    private const PRIORITIES = [
        'low',
        'normal',
        'high',
        'urgent',
    ];

    public function index(Request $request)
    {
        Gate::authorize('aid_requests.view');

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(self::STATUSES)],
            'priority' => ['nullable', Rule::in(self::PRIORITIES)],
        ]);

        $query = AidRequest::with([
            'beneficiary',
            'project',
        ]);

        if ($request->filled('q')) {
            $search = $filters['q'];

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhereHas('beneficiary', function ($b) use ($search) {
                        $b->where('full_name', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $filters['status']);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $filters['priority']);
        }

        $aidRequests = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $statuses = self::STATUSES;
        $priorities = self::PRIORITIES;

        return view(
            'dashboard.pages.aid-requests.index',
            compact('aidRequests', 'statuses', 'priorities')
        );
    }

    public function create()
    {
        Gate::authorize('aid_requests.view');
        Gate::authorize('aid_requests.create');

        $beneficiaries = Beneficiary::where('is_active', true)
            ->orderBy('full_name')
            ->get();

        $projects = Project::whereIn('status', ['pending', 'active'])
            ->orderBy('name_ar')
            ->get();

        $priorities = self::PRIORITIES;

        return view(
            'dashboard.pages.aid-requests.create',
            compact('beneficiaries', 'projects', 'priorities')
        );
    }

    public function store(Request $request)
    {
        Gate::authorize('aid_requests.view');
        Gate::authorize('aid_requests.create');

        $data = $this->validatedData($request);

        $data['status'] = 'pending';
        $data['created_by'] = auth('admin')->id();

        AidRequest::create($data);

        return redirect()
            ->route('dashboard.aid-requests.index')
            ->with('success', __('تم إضافة طلب المساعدة بنجاح.'));
    }

    public function show(AidRequest $aidRequest)
    {
        Gate::authorize('aid_requests.view');

        $aidRequest->load([
            'beneficiary',
            'project',
            'creator',
            'reviewer',
        ]);

        return view(
            'dashboard.pages.aid-requests.show',
            compact('aidRequest')
        );
    }

    public function edit(AidRequest $aidRequest)
    {
        Gate::authorize('aid_requests.view');
        Gate::authorize('aid_requests.update');

        if ($aidRequest->status !== 'pending') {
            return redirect()
                ->route('dashboard.aid-requests.show', $aidRequest)
                ->with('error', __('لا يمكن تعديل طلب تم اتخاذ قرار بشأنه.'));
        }

        $beneficiaries = Beneficiary::where('is_active', true)
            ->orderBy('full_name')
            ->get();

        $projects = Project::whereIn('status', ['pending', 'active'])
            ->orderBy('name_ar')
            ->get();

        $priorities = self::PRIORITIES;

        return view(
            'dashboard.pages.aid-requests.edit',
            compact(
                'aidRequest',
                'beneficiaries',
                'projects',
                'priorities'
            )
        );
    }

    public function update(
        Request $request,
        AidRequest $aidRequest
    ) {
        Gate::authorize('aid_requests.view');
        Gate::authorize('aid_requests.update');

        $data = $this->validatedData($request);

        DB::transaction(function () use ($aidRequest, $data) {
            $record = AidRequest::lockForUpdate()
                ->findOrFail($aidRequest->id);

            $this->ensurePending($record);

            $record->update($data);
        });

        return redirect()
            ->route('dashboard.aid-requests.show', $aidRequest)
            ->with('success', __('تم تعديل طلب المساعدة بنجاح.'));
    }

    public function approve(AidRequest $aidRequest)
    {
        Gate::authorize('aid_requests.view');
        Gate::authorize('aid_requests.approve');

        $this->review($aidRequest, 'approved');

        return redirect()
            ->route('dashboard.aid-requests.show', $aidRequest)
            ->with('success', __('تم قبول طلب المساعدة بنجاح.'));
    }

    public function reject(
        Request $request,
        AidRequest $aidRequest
    ) {
        Gate::authorize('aid_requests.view');
        Gate::authorize('aid_requests.reject');

        $data = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        $this->review(
            $aidRequest,
            'rejected',
            $data['rejection_reason']
        );

        return redirect()
            ->route('dashboard.aid-requests.show', $aidRequest)
            ->with('success', __('تم رفض طلب المساعدة بنجاح.'));
    }

    private function review(
        AidRequest $aidRequest,
        string $status,
        ?string $reason = null
    ): void {
        DB::transaction(function () use (
            $aidRequest,
            $status,
            $reason
        ) {
            $record = AidRequest::lockForUpdate()
                ->findOrFail($aidRequest->id);

            $this->ensurePending($record);

            $record->update([
                'status' => $status,
                'reviewed_by' => auth('admin')->id(),
                'reviewed_at' => now(),
                'rejection_reason' => $reason,
            ]);
        });
    }

    private function ensurePending(AidRequest $aidRequest): void
    {
        if ($aidRequest->status !== 'pending') {
            throw ValidationException::withMessages([
                'status' => __('تم اتخاذ قرار بشأن هذا الطلب مسبقاً.'),
            ]);
        }
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'beneficiary_id' => [
                'required',
                'integer',
                Rule::exists('beneficiaries', 'id')
                    ->where('is_active', true),
            ],

            'project_id' => [
                'required',
                'integer',
                Rule::exists('projects', 'id')
                    ->whereIn('status', ['pending', 'active']),
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
                'max:5000',
            ],

            'request_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'priority' => [
                'required',
                Rule::in(self::PRIORITIES),
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);
    }
}