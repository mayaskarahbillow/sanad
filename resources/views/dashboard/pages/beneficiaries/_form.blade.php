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
    <input type="text" name="full_name"
           class="form-control"
           value="{{ old('full_name', $beneficiary?->full_name) }}"
           maxlength="255" required>
</div>

<div class="form-group mb-3">
    <label>{{ __('الرقم الوطني') }}</label>
    <input type="text" name="national_id"
           class="form-control"
           maxlength="50"
           value="{{ old('national_id', $beneficiary?->national_id) }}">
</div>

<div class="form-group mb-3">
    <label>{{ __('الجنس') }}</label>

    <select name="gender" class="form-control" required>
        <option value="">{{ __('اختر الجنس') }}</option>

        <option value="male"
            @selected(old('gender', $beneficiary?->gender) === 'male')>
            {{ __('ذكر') }}
        </option>

        <option value="female"
            @selected(old('gender', $beneficiary?->gender) === 'female')>
            {{ __('أنثى') }}
        </option>
    </select>
</div>

<div class="form-group mb-3">
    <label>{{ __('تاريخ الميلاد') }}</label>

    <input type="date" name="birth_date"
           class="form-control"
           max="{{ now()->toDateString() }}"
           value="{{ old('birth_date', $beneficiary?->birth_date?->format('Y-m-d')) }}">
</div>

<div class="form-group mb-3">
    <label>{{ __('رقم الهاتف') }}</label>

    <input type="tel" name="phone"
           class="form-control"
           maxlength="30"
           value="{{ old('phone', $beneficiary?->phone) }}">
</div>

<div class="form-group mb-3">
    <label>{{ __('العنوان') }}</label>

    <input type="text" name="address"
           class="form-control"
           maxlength="255"
           value="{{ old('address', $beneficiary?->address) }}">
</div>

<div class="form-group mb-3">
    <label>{{ __('الحالة الاجتماعية') }}</label>

    <select name="marital_status" class="form-control">
        <option value="">{{ __('اختر الحالة الاجتماعية') }}</option>

        @foreach([
            'single' => __('أعزب'),
            'married' => __('متزوج'),
            'divorced' => __('مطلق'),
            'widowed' => __('أرمل')
        ] as $value => $label)

            <option value="{{ $value }}"
                @selected(old('marital_status', $beneficiary?->marital_status) === $value)>
                {{ $label }}
            </option>

        @endforeach
    </select>
</div>

<div class="form-group mb-3">
    <label>{{ __('الملاحظات') }}</label>

    <textarea name="notes"
              class="form-control"
              maxlength="5000"
              rows="4">{{ old('notes', $beneficiary?->notes) }}</textarea>
</div>

<button type="submit" class="btn btn-primary">
    {{ __('حفظ') }}
</button>

<a href="{{ route('dashboard.beneficiaries.index') }}"
   class="btn btn-secondary">
    {{ __('إلغاء') }}
</a>