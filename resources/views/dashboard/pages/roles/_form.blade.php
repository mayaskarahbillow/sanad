@php
    $groups = [
        'dashboard' => 'لوحة التحكم',
        'roles' => 'الأدوار',
        'admins' => 'الموظفون',
        'projects' => 'المشاريع',
        'categories' => 'التصنيفات',
        'project_categories' => 'تصنيفات المشاريع',
        'beneficiaries' => 'المستفيدون',
        'family_members' => 'أفراد الأسرة',
        'documents' => 'الوثائق',
        'aid_requests' => 'طلبات المساعدة',
        'donors' => 'المتبرعون',
        'donations' => 'التبرعات',
        'warehouses' => 'المستودعات',
        'inventory' => 'المخزون',
        'distributions' => 'التوزيع',
        'reports' => 'التقارير',
        'logs' => 'سجل النشاطات',
    ];
@endphp
<div class="card mb-3"><div class="card-body">
    <label for="name">{{ __('website.role_name') }}</label>
    <input id="name" name="name" class="form-control" value="{{ old('name', $role->name ?? '') }}" maxlength="255" required>
</div></div>
<p class="text-muted">{{ __('website.choose_which_permissions_to_grant_or_deny_unspecified_leaves_the_decis') }}</p>
@foreach($grouped as $group => $abilities)
    <div class="card mb-3">
        <div class="card-header font-weight-bold">{{ __($groups[$group] ?? $group) }}</div>
        <div class="card-body py-2">
            @foreach($abilities as $code => $label)
                @php($current = old('abilities', $selected)[$code] ?? 'inherit')
                <div class="d-flex flex-wrap justify-content-between align-items-center py-2" style="gap:12px;border-bottom:1px solid var(--line);">
                    <div><strong>{{ __($label) }}</strong></div>
                    <div class="d-flex flex-wrap" style="gap:12px;">
                        @foreach(['allow'=>'سماح','deny'=>'منع','inherit'=>'غير محدد'] as $value => $text)
                            <label class="mb-0 font-weight-normal"><input type="radio" name="abilities[{{ $code }}]" value="{{ $value }}" @checked($current === $value)> {{ __($text) }}</label>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endforeach
<div class="d-flex flex-wrap" style="gap:10px;">
    <button type="submit" class="btn btn-primary">{{ __('website.save_role') }}</button>
    <a href="{{ route('dashboard.roles.index') }}" class="btn btn-outline-primary">{{ __('website.cancel') }}</a>
</div>
