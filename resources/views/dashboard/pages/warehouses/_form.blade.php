<div class="row">

    <div class="col-md-6 mb-3">
        <label>{{ __('website.warehouse_name') }} *</label>
        <input type="text" name="name"
               class="form-control"
               maxlength="255"
               value="{{ old('name', $warehouse->name ?? '') }}"
               required>

        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label>{{ __('website.warehouse_location') }} *</label>
        <input type="text" name="location"
               class="form-control"
               maxlength="255"
               value="{{ old('location', $warehouse->location ?? '') }}"
               required>

        @error('location')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label>{{ __('website.warehouse_manager') }}</label>
        <input type="text" name="manager_name"
               class="form-control"
               maxlength="255"
               value="{{ old('manager_name', $warehouse->manager_name ?? '') }}">

        @error('manager_name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label>{{ __('website.phone_number') }}</label>
        <input type="text" name="phone"
               class="form-control"
               maxlength="30"
               value="{{ old('phone', $warehouse->phone ?? '') }}">

        @error('phone')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-12 mb-3">
        <label>{{ __('website.notes') }}</label>

        <textarea name="notes"
                  class="form-control"
                  maxlength="5000"
                  rows="4">{{ old('notes', $warehouse->notes ?? '') }}</textarea>

        @error('notes')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

</div>