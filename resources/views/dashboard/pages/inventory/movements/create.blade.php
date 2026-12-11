@extends('layouts.dashboard.index')

@section('title', __('website.record_stock_movement'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">{{ __('website.record_stock_movement') }}</h3>
    </div>

    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('dashboard.stock-movements.store') }}">

            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label>{{ __('website.warehouse') }} *</label>

                    <select name="warehouse_id"
                            class="form-control" required>

                        <option value="">
                            {{ __('website.select_warehouse') }}
                        </option>

                        @foreach($warehouses as $warehouse)

                            <option value="{{ $warehouse->id }}"
                                @selected(old('warehouse_id') == $warehouse->id)>
                                {{ $warehouse->name }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-6 mb-3">

                    <label>{{ __('website.item') }} *</label>

                    <select name="inventory_item_id"
                            class="form-control" required>

                        <option value="">
                            {{ __('website.select_item') }}
                        </option>

                        @foreach($items as $item)

                            <option value="{{ $item->id }}"
                                @selected(old('inventory_item_id') == $item->id)>
                                {{ $item->name }} -
                                {{ $item->code }} -
                                {{ $item->unit }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-6 mb-3">

                    <label>{{ __('website.movement_type') }} *</label>

                    <select name="type" id="movement_type"
                            class="form-control" required>

                        <option value="in"
                            @selected(old('type', 'in') === 'in')>
                            {{ __('website.stock_in') }}
                        </option>

                        <option value="out"
                            @selected(old('type') === 'out')>
                            {{ __('website.stock_out') }}
                        </option>

                    </select>

                </div>

                <div class="col-md-6 mb-3">

                    <label>{{ __('website.movement_date') }} *</label>

                    <input type="date"
                           name="movement_date"
                           class="form-control"
                           value="{{ old('movement_date', now()->format('Y-m-d')) }}"
                           required>

                </div>

                @can('donations.view')

                    <div class="col-md-12 mb-3">

                        <label>{{ __('website.in_kind_donation') }}</label>

                        <select name="donation_id"
                                id="donation_id"
                                class="form-control">

                            <option value="">
                                {{ __('website.no_linked_donation') }}
                            </option>

                            @foreach($donations as $donation)

                                <option value="{{ $donation->id }}"
                                    @selected(old('donation_id') == $donation->id)>

                                    #{{ $donation->id }} -
                                    {{ $donation->item_name }} -
                                    {{ $donation->quantity }}
                                    {{ $donation->unit }}

                                </option>

                            @endforeach

                        </select>

                        <small class="text-muted">
                            {{ __('website.the_donation_quantity_is_used_automatically_when_an_in_kind_donation_i') }}
                        </small>

                    </div>

                @endcan

                <div class="col-md-6 mb-3"
                     id="quantity_container">

                    <label>{{ __('website.quantity') }} *</label>

                    <input type="number"
                           name="quantity"
                           id="movement_quantity"
                           class="form-control"
                           min="0.001"
                           max="999999999.999"
                           step="0.001"
                           value="{{ old('quantity') }}">

                </div>

                <div class="col-md-12 mb-3">

                    <label>{{ __('website.notes') }}</label>

                    <textarea name="notes"
                              class="form-control"
                              maxlength="5000"
                              rows="4">{{ old('notes') }}</textarea>

                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                {{ __('website.save') }}
            </button>

            <a href="{{ route('dashboard.stock-movements.index') }}"
               class="btn btn-secondary">
                {{ __('رجوع') }}
            </a>

        </form>

    </div>

</div>

<script>
    (function () {

        const donation = document.getElementById('donation_id');
        const quantity = document.getElementById('movement_quantity');
        const container = document.getElementById('quantity_container');
        const type = document.getElementById('movement_type');

        function toggleFields() {

            const linked = donation && donation.value !== '';

            quantity.disabled = !!linked;
            quantity.required = !linked;

            container.classList.toggle('d-none', !!linked);

            if (linked) {
                type.value = 'in';
            }

            type.options[1].disabled = !!linked;
        }

        if (donation) {
            donation.addEventListener('change', toggleFields);
        }

        toggleFields();

    })();
</script>

@endsection