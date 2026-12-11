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
    <label>{{ __('website.full_name') }}</label>
    <input type="text" name="full_name"
           class="form-control"
           value="{{ old('full_name', $beneficiary?->full_name) }}"
           maxlength="255" required>
</div>

<div class="form-group mb-3">
    <label>{{ __('website.national_id_number') }}</label>
    <input type="text" name="national_id"
           class="form-control"
           maxlength="50"
           value="{{ old('national_id', $beneficiary?->national_id) }}">
</div>

<div class="form-group mb-3">
    <label>{{ __('website.gender') }}</label>

    <select name="gender" class="form-control" required>
        <option value="">{{ __('website.select_gender') }}</option>

        <option value="male"
            @selected(old('gender', $beneficiary?->gender) === 'male')>
            {{ __('website.male') }}
        </option>

        <option value="female"
            @selected(old('gender', $beneficiary?->gender) === 'female')>
            {{ __('website.female') }}
        </option>
    </select>
</div>

<div class="form-group mb-3">
    <label>{{ __('website.date_of_birth') }}</label>

    <input type="date" name="birth_date"
           class="form-control"
           max="{{ now()->toDateString() }}"
           value="{{ old('birth_date', $beneficiary?->birth_date?->format('Y-m-d')) }}">
</div>

<div class="form-group mb-3">
    <label>{{ __('website.phone_number') }}</label>

    <input type="tel" name="phone"
           class="form-control"
           maxlength="30"
           value="{{ old('phone', $beneficiary?->phone) }}">
</div>

<div class="form-group mb-3">
    <label>{{ __('website.address') }}</label>

    <input type="text" name="address"
           class="form-control"
           maxlength="255"
           value="{{ old('address', $beneficiary?->address) }}">
</div>

<div class="form-group mb-3">
    <label>{{ __('website.marital_status') }}</label>

    <select name="marital_status" class="form-control">
        <option value="">{{ __('website.select_marital_status') }}</option>

        @foreach([
            'single' => __('website.single'),
            'married' => __('website.married'),
            'divorced' => __('website.divorced'),
            'widowed' => __('website.widowed')
        ] as $value => $label)

            <option value="{{ $value }}"
                @selected(old('marital_status', $beneficiary?->marital_status) === $value)>
                {{ $label }}
            </option>

        @endforeach
    </select>
</div>

<div class="form-group mb-3">
    <label>{{ __('website.notes') }}</label>

    <textarea name="notes"
              class="form-control"
              maxlength="5000"
              rows="4">{{ old('notes', $beneficiary?->notes) }}</textarea>
</div>

<button type="submit" class="btn btn-primary">
    {{ __('website.save') }}
</button>

<a href="{{ route('dashboard.beneficiaries.index') }}"
   class="btn btn-secondary">
    {{ __('website.cancel') }}
</a>