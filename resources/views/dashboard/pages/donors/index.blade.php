@extends('layouts.dashboard.index')

@section('title', __('إدارة المتبرعين'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">{{ __('إدارة المتبرعين') }}</h3>

        @can('donors.create')
            <a href="{{ route('dashboard.donors.create') }}"
               class="btn btn-primary">
                {{ __('إضافة متبرع') }}
            </a>
        @endcan
    </div>

    <div class="card-body">

        @include('dashboard.pages.roles._messages')

        <form method="GET"
              action="{{ route('dashboard.donors.index') }}"
              class="row mb-3">

            <div class="col-md-4 mb-2">
                <input type="text"
                       name="q"
                       class="form-control"
                       value="{{ request('q') }}"
                       placeholder="{{ __('البحث عن متبرع') }}">
            </div>

            <div class="col-md-3 mb-2">
                <select name="type" class="form-control">
                    <option value="">{{ __('جميع الأنواع') }}</option>

                    <option value="individual"
                        @selected(request('type') === 'individual')>
                        {{ __('فرد') }}
                    </option>

                    <option value="organization"
                        @selected(request('type') === 'organization')>
                        {{ __('مؤسسة') }}
                    </option>
                </select>
            </div>

            <div class="col-md-3 mb-2">
                <select name="status" class="form-control">
                    <option value="">{{ __('جميع الحالات') }}</option>

                    <option value="1"
                        @selected(request('status') === '1')>
                        {{ __('فعال') }}
                    </option>

                    <option value="0"
                        @selected(request('status') === '0')>
                        {{ __('غير فعال') }}
                    </option>
                </select>
            </div>

            <div class="col-md-2 mb-2">
                <button type="submit" class="btn btn-primary">
                    {{ __('بحث') }}
                </button>

                <a href="{{ route('dashboard.donors.index') }}"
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
                        <th>{{ __('اسم المتبرع') }}</th>
                        <th>{{ __('نوع المتبرع') }}</th>
                        <th>{{ __('رقم الهاتف') }}</th>
                        <th>{{ __('البريد الإلكتروني') }}</th>
                        <th>{{ __('الحالة') }}</th>
                        <th>{{ __('الإجراءات') }}</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($donors as $donor)

                        <tr>
                            <td>{{ $donor->id }}</td>

                            <td>{{ $donor->name }}</td>

                            <td>
                                {{ $donor->type === 'individual'
                                    ? __('فرد')
                                    : __('مؤسسة') }}
                            </td>

                            <td>{{ $donor->phone ?? '-' }}</td>

                            <td>{{ $donor->email ?? '-' }}</td>

                            <td>
                                <span class="badge {{ $donor->is_active ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $donor->is_active
                                        ? __('فعال')
                                        : __('غير فعال') }}
                                </span>
                            </td>

                            <td>

                                @can('donors.view')
                                    <a href="{{ route('dashboard.donors.show', $donor) }}"
                                       class="btn btn-info btn-sm">
                                        {{ __('عرض') }}
                                    </a>
                                @endcan

                                @can('donors.update')
                                    <a href="{{ route('dashboard.donors.edit', $donor) }}"
                                       class="btn btn-warning btn-sm">
                                        {{ __('تعديل') }}
                                    </a>
                                @endcan

                                @can('donors.status')
                                    <form method="POST"
                                          action="{{ route('dashboard.donors.status', $donor) }}"
                                          class="d-inline">

                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden"
                                               name="is_active"
                                               value="{{ $donor->is_active ? 0 : 1 }}">

                                        <button type="submit"
                                                class="btn btn-sm {{ $donor->is_active ? 'btn-danger' : 'btn-success' }}">

                                            {{ $donor->is_active
                                                ? __('تعطيل')
                                                : __('تفعيل') }}

                                        </button>

                                    </form>
                                @endcan

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                {{ __('لا يوجد متبرعون') }}
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $donors->links() }}

    </div>

</div>

@endsection