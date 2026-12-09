@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-group mb-3">
    <label>{{ __('الاسم الكامل') }}</label>

    <input type="text"
           name="full_name"
           class="form-control"
           maxlength="255"
           value="{{ old('full_name', $familyMember?->full_name) }}"
           required>
</div>

<div class="form-group mb-3">
    <label>{{ __('صلة القرابة') }}</label>

    <select name="relationship"
            class="form-control" required>

        <option value="">
            {{ __('اختر صلة القرابة') }}
        </option>

        @foreach([
            'husband' => __('زوج'),
            'wife' => __('زوجة'),
            'son' => __('ابن'),
            'daughter' => __('ابنة'),
            'father' => __('أب'),
            'mother' => __('أم'),
            'brother' => __('أخ'),
            'sister' => __('أخت'),
            'other' => __('أخرى'),
        ] as $value => $label)

            <option value="{{ $value }}"
                @selected(old('relationship', $familyMember?->relationship) === $value)>
                {{ $label }}
            </option>

        @endforeach

    </select>
</div>

<div class="form-group mb-3">
    <label>{{ __('الجنس') }}</label>

    <select name="gender" class="form-control" required>

        <option value="">{{ __('اختر الجنس') }}</option>

        <option value="male"
            @selected(old('gender', $familyMember?->gender) === 'male')>
            {{ __('ذكر') }}
        </option>

        <option value="female"
            @selected(old('gender', $familyMember?->gender) === 'female')>
            {{ __('أنثى') }}
        </option>

    </select>
</div>

<div class="form-group mb-3">
    <label>{{ __('تاريخ الميلاد') }}</label>

    <input type="date"
           name="birth_date"
           class="form-control"
           max="{{ now()->toDateString() }}"
           value="{{ old('birth_date', $familyMember?->birth_date?->format('Y-m-d')) }}">
</div>

<div class="form-group mb-3">
    <label>{{ __('الملاحظات') }}</label>

    <textarea name="notes"
              class="form-control"
              rows="4"
              maxlength="5000">{{ old('notes', $familyMember?->notes) }}</textarea>
</div>

<button type="submit" class="btn btn-primary">
    {{ __('حفظ') }}
</button>

<a href="{{ route('dashboard.beneficiaries.family-members.index', $beneficiary) }}"
   class="btn btn-secondary">
    {{ __('إلغاء') }}
</a>