@extends('layouts.dashboard.index')
@section('title', __('activity.title'))
@section('content')
    <h1 class="h3 font-weight-bold mb-1">{{ __('activity.title') }}</h1>
    <p class="text-muted mb-4">{{ __('activity.description') }}</p>
    <div class="card"><div class="card-body">
        <div class="table-responsive"><table class="table table-hover" style="text-align:start;">
            <thead><tr><th>{{ __('activity.actor') }}</th><th>{{ __('activity.action') }}</th><th>{{ __('activity.subject') }}</th><th>{{ __('activity.date') }}</th></tr></thead>
            <tbody>
            @forelse($logs as $log)
                <tr>
                    <td>{{ $log->admin?->name ?? __('activity.system') }}</td>
                    <td>{{ __('activity.actions.'.$log->action) }}</td>
                    <td>{{ $log->subject_name }} <span class="text-muted small">({{ __('activity.subjects.'.$log->subject_type) }})</span></td>
                    <td><span dir="ltr">{{ $log->created_at->format('Y-m-d H:i') }}</span></td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">{{ __('activity.empty') }}</td></tr>
            @endforelse
            </tbody>
        </table></div>
        {{ $logs->links('pagination::bootstrap-4') }}
    </div></div>
@endsection
