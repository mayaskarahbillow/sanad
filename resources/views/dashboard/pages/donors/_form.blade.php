<div class="row">

    <div class="col-md-6 mb-3">
        <label>{{ __('اسم المتبرع') }} *</label>
        <input type="text"
               name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $donor->name ?? '') }}"
               maxlength="255"
               required>

        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label>{{ __('نوع المتبرع') }} *</label>

        <select name="type" class="form-control" required>
            <option value="individual"
                @selected(old('type', $donor->type ?? 'individual') === 'individual')>
                {{ __('فرد') }}
            </option>

            <option value="organization"
                @selected(old('type', $donor->type ?? '') === 'organization')>
                {{ __('مؤسسة') }}
            </option>
        </select>

        @error('type')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label>{{ __('رقم الهاتف') }}</label>
        <input type="text"
               name="phone"
               class="form-control"
               maxlength="30"
               value="{{ old('phone', $donor->phone ?? '') }}">

        @error('phone')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label>{{ __('البريد الإلكتروني') }}</label>
        <input type="email"
               name="email"
               class="form-control"
               maxlength="255"
               value="{{ old('email', $donor->email ?? '') }}">

        @error('email')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-12 mb-3">
        <label>{{ __('العنوان') }}</label>
        <input type="text"
               name="address"
               class="form-control"
               maxlength="255"
               value="{{ old('address', $donor->address ?? '') }}">

        @error('address')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-12 mb-3">
        <label>{{ __('الملاحظات') }}</label>
        <textarea name="notes"
                  class="form-control"
                  rows="4"
                  maxlength="5000">{{ old('notes', $donor->notes ?? '') }}</textarea>

        @error('notes')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

</div>