@extends('layouts.dashboard.index')
@section('title', __('الأدوار والصلاحيات'))
@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4" style="gap:12px;">
        <div><h1 class="h3 font-weight-bold mb-1">{{ __('الأدوار والصلاحيات') }}</h1><p class="text-muted mb-0">{{ __('إدارة صلاحيات فريق العمل في سند') }}</p></div>
        @if(auth('admin')->user()->super_admin)
            <a href="{{ route('dashboard.roles.create') }}" class="btn btn-primary">+ {{ __('إضافة دور') }}</a>
        @endif
    </div>
    @include('dashboard.pages.roles._messages')
    <div class="card"><div class="card-body">
        <div class="table-responsive"><table class="table table-hover" style="text-align:start;">
            <thead><tr><th>{{ __('اسم الدور') }}</th><th>{{ __('عدد الصلاحيات المحددة') }}</th><th>{{ __('الإجراءات') }}</th></tr></thead>
            <tbody>
                @forelse($roles as $role)
                    <tr><td>{{ $role->name }}</td><td>{{ $role->abilities_count }}</td><td>
                        @if(auth('admin')->user()->super_admin)
                            <div class="d-flex flex-wrap" style="gap:8px;">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('dashboard.roles.edit', $role) }}">{{ __('تعديل') }}</a>
                                <form method="POST" action="{{ route('dashboard.roles.destroy', $role) }}" onsubmit="return confirm(this.dataset.message)" data-message="{{ __('هل تريد حذف هذا الدور؟') }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">{{ __('حذف') }}</button>
                                </form>
                            </div>
                        @else — @endif
                    </td></tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-4">{{ __('لا توجد أدوار حتى الآن.') }}</td></tr>
                @endforelse
            </tbody>
        </table></div>
        {{ $roles->links('pagination::bootstrap-4') }}
    </div></div>
@endsection
