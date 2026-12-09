@extends('layouts.dashboard.index')

@section('title', __('إدارة التبرعات'))

@section('content')

<div class="card">

    <div class="card-header">

        <h3 class="card-title">{{ __('إدارة التبرعات') }}</h3>

        @can('donations.create')
            <a href="{{ route('dashboard.donations.create') }}"
               class="btn btn-primary">
                {{ __('إضافة تبرع') }}
            </a>
        @endcan

    </div>

    <div class="card-body">

        @include('dashboard.pages.roles._messages')

        <form method="GET"
              action="{{ route('dashboard.donations.index') }}"
              class="row mb-3">

            <div class="col-md-5 mb-2">
                <input type="text"
                       name="q"
                       class="form-control"
                       value="{{ request('q') }}"
                       placeholder="{{ __('البحث عن تبرع') }}">
            </div>

            <div class="col-md-4 mb-2">

                <select name="type" class="form-control">

                    <option value="">
                        {{ __('جميع الأنواع') }}
                    </option>

                    <option value="cash"
                        @selected(request('type') === 'cash')>
                        {{ __('نقدي') }}
                    </option>

                    <option value="in_kind"
                        @selected(request('type') === 'in_kind')>
                        {{ __('عيني') }}
                    </option>

                </select>

            </div>

            <div class="col-md-3 mb-2">

                <button class="btn btn-primary" type="submit">
                    {{ __('بحث') }}
                </button>

                <a href="{{ route('dashboard.donations.index') }}"
                   class="btn btn-secondary">
                    {{ __('إعادة ضبط') }}
                </a>

            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('المتبرع') }}</th>
                        <th>{{ __('المشروع') }}</th>
                        <th>{{ __('نوع التبرع') }}</th>
                        <th>{{ __('قيمة التبرع') }}</th>
                        <th>{{ __('تاريخ التبرع') }}</th>
                        <th>{{ __('الإجراءات') }}</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($donations as $donation)

                        <tr>

                            <td>{{ $donation->id }}</td>

                            <td>{{ $donation->donor?->name ?? '-' }}</td>

                            <td>
                                {{ $donation->project?->name
                                    ?? $donation->project?->title
                                    ?? '-' }}
                            </td>

                            <td>
                                <span class="badge {{ $donation->type === 'cash' ? 'badge-success' : 'badge-info' }}">

                                    {{ $donation->type === 'cash'
                                        ? __('نقدي')
                                        : __('عيني') }}

                                </span>
                            </td>

                            <td>

                                @if($donation->type === 'cash')

                                    {{ $donation->amount }}
                                    {{ $donation->currency }}

                                @else

                                    {{ $donation->item_name }}
                                    -
                                    {{ $donation->quantity }}
                                    {{ $donation->unit }}

                                @endif

                            </td>

                            <td>
                                {{ $donation->donation_date?->format('Y-m-d') }}
                            </td>

                            <td>

                                @can('donations.view')

                                    <a href="{{ route('dashboard.donations.show', $donation) }}"
                                       class="btn btn-info btn-sm">
                                        {{ __('عرض') }}
                                    </a>

                                @endcan

                                @can('donations.update')

                                    <a href="{{ route('dashboard.donations.edit', $donation) }}"
                                       class="btn btn-warning btn-sm">
                                        {{ __('تعديل') }}
                                    </a>

                                @endcan

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                {{ __('لا توجد تبرعات') }}
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $donations->links() }}

    </div>

</div>

@endsection