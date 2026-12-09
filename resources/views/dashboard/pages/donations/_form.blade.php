<div class="row">

    <div class="col-md-6 mb-3">
        <label>{{ __('المتبرع') }} *</label>

        <select name="donor_id" class="form-control" required>
            <option value="">{{ __('اختر المتبرع') }}</option>

            @foreach($donors as $donor)
                <option value="{{ $donor->id }}"
                    @selected(old('donor_id', $donation->donor_id ?? '') == $donor->id)>
                    {{ $donor->name }}
                </option>
            @endforeach
        </select>

        @error('donor_id')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label>{{ __('المشروع') }}</label>

        <select name="project_id" class="form-control">
            <option value="">{{ __('بدون مشروع') }}</option>

            @foreach($projects as $project)
                <option value="{{ $project->id }}"
                    @selected(old('project_id', $donation->project_id ?? '') == $project->id)>
                    {{ $project->name ?? $project->title ?? $project->id }}
                </option>
            @endforeach
        </select>

        @error('project_id')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label>{{ __('نوع التبرع') }} *</label>

        <select name="type" id="donation_type"
                class="form-control" required>

            <option value="cash"
                @selected(old('type', $donation->type ?? 'cash') === 'cash')>
                {{ __('نقدي') }}
            </option>

            <option value="in_kind"
                @selected(old('type', $donation->type ?? '') === 'in_kind')>
                {{ __('عيني') }}
            </option>

        </select>

        @error('type')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label>{{ __('تاريخ التبرع') }} *</label>

        <input type="date"
               name="donation_date"
               class="form-control"
               value="{{ old('donation_date', isset($donation) ? $donation->donation_date?->format('Y-m-d') : now()->format('Y-m-d')) }}"
               required>

        @error('donation_date')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

</div>

<div id="cash_fields" class="row">

    <div class="col-md-6 mb-3">
        <label>{{ __('المبلغ') }} *</label>

        <input type="number"
               name="amount"
               min="0.01"
               step="0.01"
               class="form-control"
               value="{{ old('amount', $donation->amount ?? '') }}">

        @error('amount')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label>{{ __('العملة') }} *</label>

        <select name="currency" class="form-control">
            @foreach(['SYP', 'USD', 'EUR', 'TRY'] as $currency)
                <option value="{{ $currency }}"
                    @selected(old('currency', $donation->currency ?? 'SYP') === $currency)>
                    {{ $currency }}
                </option>
            @endforeach
        </select>

        @error('currency')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

</div>

<div id="kind_fields" class="row">

    <div class="col-md-4 mb-3">
        <label>{{ __('اسم المادة') }} *</label>

        <input type="text"
               name="item_name"
               class="form-control"
               value="{{ old('item_name', $donation->item_name ?? '') }}">

        @error('item_name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label>{{ __('الكمية') }} *</label>

        <input type="number"
               name="quantity"
               min="0.001"
               step="0.001"
               class="form-control"
               value="{{ old('quantity', $donation->quantity ?? '') }}">

        @error('quantity')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label>{{ __('الوحدة') }} *</label>

        <input type="text"
               name="unit"
               class="form-control"
               value="{{ old('unit', $donation->unit ?? '') }}">

        @error('unit')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

</div>

<div class="mb-3">
    <label>{{ __('الملاحظات') }}</label>

    <textarea name="notes"
              class="form-control"
              maxlength="5000"
              rows="4">{{ old('notes', $donation->notes ?? '') }}</textarea>

    @error('notes')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<script>
    (function () {
        const type = document.getElementById('donation_type');
        const cash = document.getElementById('cash_fields');
        const kind = document.getElementById('kind_fields');

        function toggleFields() {
            const isCash = type.value === 'cash';

            cash.classList.toggle('d-none', !isCash);
            kind.classList.toggle('d-none', isCash);

            cash.querySelectorAll('input, select').forEach(function (field) {
                field.disabled = !isCash;
                field.required = isCash;
            });

            kind.querySelectorAll('input, select').forEach(function (field) {
                field.disabled = isCash;
                field.required = !isCash;
            });
        }

        type.addEventListener('change', toggleFields);
        toggleFields();
    })();
</script>