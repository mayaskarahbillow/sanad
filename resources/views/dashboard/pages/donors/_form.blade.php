<div class="row">

    <div class="col-md-6 mb-3">
        <label>{{ __('website.donor_name') }} *</label>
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
        <label>{{ __('website.donor_type') }} *</label>

        <select name="type" class="form-control" required>
            <option value="individual"
                @selected(old('type', $donor->type ?? 'individual') === 'individual')>
                {{ __('website.individual') }}
            </option>

            <option value="organization"
                @selected(old('type', $donor->type ?? '') === 'organization')>
                {{ __('website.organization') }}
            </option>
        </select>

        @error('type')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label>{{ __('website.phone_number') }}</label>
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
        <label>{{ __('website.email') }}</label>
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
        <label>{{ __('website.address') }}</label>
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
        <label>{{ __('website.notes') }}</label>
        <textarea name="notes"
                  class="form-control"
                  rows="4"
                  maxlength="5000">{{ old('notes', $donor->notes ?? '') }}</textarea>

        @error('notes')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

</div>