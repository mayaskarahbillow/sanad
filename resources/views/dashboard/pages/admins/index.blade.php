@extends('layouts.dashboard.index')
@section('title', __('الموظفون'))
@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4" style="gap:12px;">
        <div><h1 class="h3 font-weight-bold mb-1">{{ __('الموظفون') }}</h1><p class="text-muted mb-0">{{ __('إدارة حسابات فريق العمل في سند') }}</p></div>
        @if(auth('admin')->user()->super_admin)
            @can('admins.create')
                <a class="btn btn-primary" href="{{ route('dashboard.admins.create') }}">+ {{ __('إضافة موظف') }}</a>
            @endcan
        @endif
    </div>
    @include('dashboard.pages.roles._messages')
    <div class="card"><div class="card-body">
        <form method="GET" action="{{ route('dashboard.admins.index') }}" class="row align-items-end mb-3">
            <div class="col-md-5 mb-2"><label for="q">{{ __('البحث') }}</label><input id="q" name="q" class="form-control" value="{{ $q }}" placeholder="{{ __('الاسم أو البريد الإلكتروني') }}"></div>
            <div class="col-md-3 mb-2"><label for="status">{{ __('الحالة') }}</label><select id="status" name="status" class="form-control"><option value="">{{ __('الكل') }}</option><option value="active" @selected($status === 'active')>{{ __('نشط') }}</option><option value="inactive" @selected($status === 'inactive')>{{ __('غير نشط') }}</option></select></div>
            <div class="col-md-4 mb-2"><button class="btn btn-primary">{{ __('بحث') }}</button> <a class="btn btn-outline-primary" href="{{ route('dashboard.admins.index') }}">{{ __('إلغاء الفلتر') }}</a></div>
        </form>
        <div class="table-responsive"><table class="table table-hover" style="text-align:start;">
            <thead><tr><th>{{ __('الاسم') }}</th><th>{{ __('البريد الإلكتروني') }}</th><th>{{ __('الأدوار') }}</th><th>{{ __('الحالة') }}</th><th>{{ __('المصادقة الثنائية') }}</th><th>{{ __('الإجراءات') }}</th></tr></thead>
            <tbody>
            @forelse($admins as $admin)
                <tr>
                    <td>{{ $admin->name }}</td><td dir="ltr">{{ $admin->email }}</td>
                    <td>@if($admin->super_admin)<span class="sanad-status">{{ __('مدير النظام الرئيسي') }}</span>@else{{ $admin->roles->pluck('name')->implode('، ') ?: __('بدون دور') }}@endif</td>
                    <td><span class="badge {{ $admin->status === 'active' ? 'badge-success' : 'badge-secondary' }}">{{ $admin->status === 'active' ? __('نشط') : __('غير نشط') }}</span></td>
                    <td>{{ $admin->two_factor_secret && $admin->two_factor_confirmed_at ? __('مفعلة') : __('غير مفعلة') }}</td>
                    <td>
                        @if(auth('admin')->user()->super_admin && !$admin->super_admin)
                            <div class="d-flex flex-wrap" style="gap:6px;">
                                @can('admins.update')<a class="btn btn-sm btn-outline-primary" href="{{ route('dashboard.admins.edit', $admin) }}">{{ __('تعديل') }}</a>@endcan
                                @can('admins.status')
                                    <form method="POST" action="{{ route('dashboard.admins.status', $admin) }}" onsubmit="return confirm(this.dataset.message)" data-message="{{ __('هل تريد تغيير حالة هذا الحساب؟') }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $admin->status === 'active' ? 'inactive' : 'active' }}">
                                        <button class="btn btn-sm {{ $admin->status === 'active' ? 'btn-outline-danger' : 'btn-outline-primary' }}" type="submit">{{ $admin->status === 'active' ? __('تعطيل') : __('تفعيل') }}</button>
                                    </form>
                                @endcan
                                @can('roles.assign')<a class="btn btn-sm btn-outline-primary" href="{{ route('dashboard.roles.users.index', ['q' => $admin->email]) }}">{{ __('توزيع الأدوار') }}</a>@endcan
                            </div>
                        @else — @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">{{ __('لا توجد نتائج.') }}</td></tr>
            @endforelse
            </tbody>
        </table></div>
        {{ $admins->links('pagination::bootstrap-4') }}
    </div></div>
@endsection
