@extends('layouts.dashboard.index')

@section('title', __('website.add_distribution_2'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            {{ __('website.add_distribution_2') }}
        </h3>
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
              action="{{ route('dashboard.distributions.store') }}">

            @csrf

            <div class="row">

                <div class="col-md-12 mb-3">

                    <label>{{ __('website.approved_aid_request') }} *</label>

                    <select name="aid_request_id"
                            class="form-control" required>

                        <option value="">
                            {{ __('website.select_aid_request') }}
                        </option>

                        @foreach($aidRequests as $aidRequest)

                            <option value="{{ $aidRequest->id }}"
                                @selected(old('aid_request_id') == $aidRequest->id)>

                                #{{ $aidRequest->id }} -
                                {{ $aidRequest->beneficiary?->full_name }} -
                                {{ $aidRequest->title }} -
                                {{ app()->getLocale() === 'ar'
                                    ? $aidRequest->project?->name_ar
                                    : $aidRequest->project?->name_en }}

                            </option>

                        @endforeach

                    </select>

                    @if($aidRequests->isEmpty())

                        <small class="text-warning">
                            {{ __('website.no_approved_aid_requests_are_available_for_distribution') }}
                        </small>

                    @endif

                </div>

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

                    <label>{{ __('website.distribution_date') }} *</label>

                    <input type="date"
                           name="distribution_date"
                           class="form-control"
                           max="{{ now()->format('Y-m-d') }}"
                           value="{{ old('distribution_date', now()->format('Y-m-d')) }}"
                           required>

                </div>

            </div>

            <hr>

            <h4 class="mb-3">
                {{ __('website.items_to_distribute') }}
            </h4>

            <div id="distribution_items">

                @foreach(old('items', [['inventory_item_id' => '', 'quantity' => '']]) as $index => $row)

                    <div class="row distribution-item mb-3">

                        <div class="col-md-7">

                            <label>{{ __('website.item') }} *</label>

                            <select name="items[{{ $index }}][inventory_item_id]"
                                    class="form-control" required>

                                <option value="">
                                    {{ __('website.select_item') }}
                                </option>

                                @foreach($items as $item)

                                    <option value="{{ $item->id }}"
                                        @selected(($row['inventory_item_id'] ?? '') == $item->id)>

                                        {{ $item->name }} -
                                        {{ $item->code }} -
                                        {{ $item->unit }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="col-md-3">

                            <label>{{ __('website.quantity') }} *</label>

                            <input type="number"
                                   name="items[{{ $index }}][quantity]"
                                   class="form-control"
                                   min="0.001"
                                   max="999999999.999"
                                   step="0.001"
                                   value="{{ $row['quantity'] ?? '' }}"
                                   required>

                        </div>

                        <div class="col-md-2 d-flex align-items-end">

                            <button type="button"
                                    class="btn btn-danger remove-item">

                                {{ __('website.remove') }}

                            </button>

                        </div>

                    </div>

                @endforeach

            </div>

            <button type="button"
                    id="add_item"
                    class="btn btn-success mb-3">

                + {{ __('website.add_another_item') }}

            </button>

            <hr>

            <div class="mb-3">

                <label>{{ __('website.notes') }}</label>

                <textarea name="notes"
                          class="form-control"
                          maxlength="5000"
                          rows="4">{{ old('notes') }}</textarea>

            </div>

            <div class="alert alert-info">

                {{ __('website.saving_the_distribution_will_automatically_deduct_quantities_from_stoc') }}

            </div>

            <button type="submit"
                    class="btn btn-primary">

                {{ __('website.complete_distribution') }}

            </button>

            <a href="{{ route('dashboard.distributions.index') }}"
               class="btn btn-secondary">

                {{ __('website.distribution_back') }}

            </a>

        </form>

    </div>

</div>

<template id="item_template">

    <div class="row distribution-item mb-3">

        <div class="col-md-7">

            <label>{{ __('website.item') }} *</label>

            <select class="form-control"
                    data-field="inventory_item_id"
                    required>

                <option value="">
                    {{ __('website.select_item') }}
                </option>

                @foreach($items as $item)

                    <option value="{{ $item->id }}">

                        {{ $item->name }} -
                        {{ $item->code }} -
                        {{ $item->unit }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="col-md-3">

            <label>{{ __('website.quantity') }} *</label>

            <input type="number"
                   class="form-control"
                   data-field="quantity"
                   min="0.001"
                   max="999999999.999"
                   step="0.001"
                   required>

        </div>

        <div class="col-md-2 d-flex align-items-end">

            <button type="button"
                    class="btn btn-danger remove-item">

                {{ __('website.remove') }}

            </button>

        </div>

    </div>

</template>

<script>
    (function () {

        const container =
            document.getElementById('distribution_items');

        const template =
            document.getElementById('item_template');

        const addButton =
            document.getElementById('add_item');

        function refreshRows() {

            const rows =
                container.querySelectorAll('.distribution-item');

            rows.forEach(function (row, index) {

                row.querySelector('select').name =
                    'items[' + index + '][inventory_item_id]';

                row.querySelector('input').name =
                    'items[' + index + '][quantity]';

                row.querySelector('.remove-item').disabled =
                    rows.length === 1;

            });

            addButton.disabled = rows.length >= 100;

        }

        addButton.addEventListener('click', function () {

            if (
                container.querySelectorAll('.distribution-item').length >= 100
            ) {
                return;
            }

            container.appendChild(
                template.content.cloneNode(true)
            );

            refreshRows();

        });

        container.addEventListener('click', function (event) {

            const button =
                event.target.closest('.remove-item');

            if (!button) {
                return;
            }

            if (
                container.querySelectorAll('.distribution-item').length > 1
            ) {

                button.closest('.distribution-item').remove();

                refreshRows();

            }

        });

        refreshRows();

    })();
</script>

@endsection