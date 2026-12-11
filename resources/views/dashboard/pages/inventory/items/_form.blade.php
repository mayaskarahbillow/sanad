<div class="row">

    <div class="col-md-6 mb-3">
        <label>{{ __('website.item_name') }} *</label>

        <input type="text" name="name"
               class="form-control"
               maxlength="255"
               value="{{ old('name', $inventoryItem->name ?? '') }}"
               required>

        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    @unless(isset($inventoryItem))
    <div class="col-md-6 mb-3">
        <label>
            {{ app()->getLocale() === 'ar'
                ? 'اسم المادة بالإنكليزي'
                : 'English item name' }}
        </label>

        <input type="text"
               name="name_en"
               class="form-control"
               maxlength="255"
               value="{{ old('name_en') }}">

        @error('name_en')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
@endunless

    <div class="col-md-6 mb-3">
        <label>{{ __('website.item_code') }} *</label>

        <input type="text" name="code"
               class="form-control"
               maxlength="100"
               value="{{ old('code', $inventoryItem->code ?? '') }}"
               required>

        @error('code')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label>{{ __('website.unit') }} *</label>

        <input type="text" name="unit"
               class="form-control"
               maxlength="100"
               value="{{ old('unit', $inventoryItem->unit ?? '') }}"
               required>

        @error('unit')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label>{{ __('website.minimum_stock_level') }} *</label>

        <input type="number"
               name="minimum_quantity"
               class="form-control"
               min="0"
               max="999999999.999"
               step="0.001"
               value="{{ old('minimum_quantity', $inventoryItem->minimum_quantity ?? 0) }}"
               required>

        @error('minimum_quantity')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-12 mb-3">
        <label>{{ __('website.notes') }}</label>

        <textarea name="notes"
                  class="form-control"
                  rows="4"
                  maxlength="5000">{{ old('notes', $inventoryItem->notes ?? '') }}</textarea>

        @error('notes')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

</div>