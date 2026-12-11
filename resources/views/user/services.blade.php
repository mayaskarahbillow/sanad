@extends('layouts.dashboard.index')

@section('title', __('portal.' . $page))

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            {{ __('portal.' . $page) }}
        </h3>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($page === 'projects')

            <div class="row">
                @forelse($projects as $project)
                    <div class="col-md-6 mb-3">
                        <div class="card h-100">
                            <div class="card-body">

                                <h5>
                                    {{ app()->getLocale() === 'ar'
                                        ? $project->name_ar
                                        : $project->name_en }}
                                </h5>

                                <p class="text-muted">
                                    {{ $project->location }}
                                </p>

                                <a class="btn btn-primary"
                                   href="{{ route('user.aid-requests.create', ['project' => $project->id]) }}">
                                    {{ __('portal.apply') }}
                                </a>

                            </div>
                        </div>
                    </div>
                @empty
                    <p>{{ __('portal.empty') }}</p>
                @endforelse
            </div>

            {{ $projects->links() }}

        @elseif($page === 'apply')

            @if(!$beneficiary || !$beneficiary->is_active)

                <div class="alert alert-info">
                    {{ __('portal.link_required') }}
                </div>

            @else

                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('user.aid-requests.store') }}">

                    @csrf

                    <div class="form-group">
                        <label>{{ __('portal.project') }}</label>

                        <select name="project_id"
                                class="form-control" required>

                            <option value="">
                                {{ __('portal.select_project') }}
                            </option>

                            @foreach($projects as $project)
                                <option value="{{ $project->id }}"
                                    @selected(old('project_id', request('project')) == $project->id)>

                                    {{ app()->getLocale() === 'ar'
                                        ? $project->name_ar
                                        : $project->name_en }}

                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>{{ __('portal.title') }}</label>

                        <input type="text"
                               name="title"
                               class="form-control"
                               maxlength="255"
                               value="{{ old('title') }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>{{ __('portal.description') }}</label>

                        <textarea name="description"
                                  class="form-control"
                                  rows="5"
                                  maxlength="5000"
                                  required>{{ old('description') }}</textarea>
                    </div>

                    <button class="btn btn-primary" type="submit">
                        {{ __('portal.submit') }}
                    </button>

                </form>

            @endif

        @elseif($page === 'requests')

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('portal.title') }}</th>
                            <th>{{ __('portal.project') }}</th>
                            <th>{{ __('portal.date') }}</th>
                            <th>{{ __('portal.status') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($aidRequests as $aidRequest)
                            <tr>
                                <td>{{ $aidRequest->id }}</td>

                                <td>{{ $aidRequest->title }}</td>

                                <td>
                                    {{ app()->getLocale() === 'ar'
                                        ? $aidRequest->project?->name_ar
                                        : $aidRequest->project?->name_en }}
                                </td>

                                <td>
                                    {{ $aidRequest->request_date->format('Y-m-d') }}
                                </td>

                                <td>
                                    <span class="badge badge-{{ match($aidRequest->status) {
                                        'approved' => 'success',
                                        'rejected' => 'danger',
                                        default => 'warning',
                                    } }}">
                                        {{ __('portal.' . $aidRequest->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    {{ __('portal.empty') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $aidRequests->links() }}

        @endif

    </div>
</div>

@endsection