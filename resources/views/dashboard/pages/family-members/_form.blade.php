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

    <input type="text"
           name="full_name"
           class="form-control"
           maxlength="255"
           value="{{ old('full_name', $familyMember?->full_name) }}"
           required>
</div>

<div class="form-group mb-3">
    <label>{{ __('website.relationship') }}</label>

    <select name="relationship"
            class="form-control" required>

        <option value="">
            {{ __('website.select_relationship') }}
        </option>

        @foreach([
            'husband' => __('website.husband'),
            'wife' => __('website.wife'),
            'son' => __('website.son'),
            'daughter' => __('website.daughter'),
            'father' => __('website.father'),
            'mother' => __('website.mother'),
            'brother' => __('website.brother'),
            'sister' => __('website.sister'),
            'other' => __('website.other'),
        ] as $value => $label)

            <option value="{{ $value }}"
                @selected(old('relationship', $familyMember?->relationship) === $value)>
                {{ $label }}
            </option>

        @endforeach

    </select>
</div>

<div class="form-group mb-3">
    <label>{{ __('website.gender') }}</label>

    <select name="gender" class="form-control" required>

        <option value="">{{ __('website.select_gender') }}</option>

        <option value="male"
            @selected(old('gender', $familyMember?->gender) === 'male')>
            {{ __('website.male') }}
        </option>

        <option value="female"
            @selected(old('gender', $familyMember?->gender) === 'female')>
            {{ __('website.female') }}
        </option>

    </select>
</div>

<div class="form-group mb-3">
    <label>{{ __('website.date_of_birth') }}</label>

    <input type="date"
           name="birth_date"
           class="form-control"
           max="{{ now()->toDateString() }}"
           value="{{ old('birth_date', $familyMember?->birth_date?->format('Y-m-d')) }}">
</div>

<div class="form-group mb-3">
    <label>{{ __('website.notes') }}</label>

    <textarea name="notes"
              class="form-control"
              rows="4"
              maxlength="5000">{{ old('notes', $familyMember?->notes) }}</textarea>
</div>

<button type="submit" class="btn btn-primary">
    {{ __('website.save') }}
</button>

<a href="{{ route('dashboard.beneficiaries.family-members.index', $beneficiary) }}"
   class="btn btn-secondary">
    {{ __('website.cancel') }}
</a>