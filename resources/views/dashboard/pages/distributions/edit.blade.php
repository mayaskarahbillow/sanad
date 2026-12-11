@extends('layouts.dashboard.index')

@section('title', __('website.edit_distribution_notes'))

@section('content')

<div class="card">

    <div class="card-header">

        <h3 class="card-title">

            {{ __('website.edit_distribution_notes') }}
            #{{ $distribution->id }}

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

        <div class="row">

            <div class="col-md-6 mb-3">

                <label>{{ __('website.beneficiary') }}</label>

                <input type="text"
                       class="form-control"
                       value="{{ $distribution->aidRequest?->beneficiary?->full_name }}"
                       readonly>

            </div>

            <div class="col-md-6 mb-3">

                <label>{{ __('website.aid_request') }}</label>

                <input type="text"
                       class="form-control"
                       value="{{ $distribution->aidRequest?->title }}"
                       readonly>

            </div>

            <div class="col-md-6 mb-3">

                <label>{{ __('website.warehouse') }}</label>

                <input type="text"
                       class="form-control"
                       value="{{ $distribution->warehouse?->name }}"
                       readonly>

            </div>

            <div class="col-md-6 mb-3">

                <label>{{ __('website.distribution_date') }}</label>

                <input type="text"
                       class="form-control"
                       value="{{ $distribution->distribution_date?->format('Y-m-d') }}"
                       readonly>

            </div>

        </div>

        <hr>

        <h4 class="mb-3">
            {{ __('website.distributed_items') }}
        </h4>

        <div class="table-responsive">

            <table class="table table-bordered">

                <thead>

                    <tr>
                        <th>{{ __('website.item') }}</th>
                        <th>{{ __('website.quantity') }}</th>
                        <th>{{ __('website.unit') }}</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($distribution->items as $row)

                        <tr>

                            <td>{{ $row->item?->name }}</td>

                            <td>
                                {{ rtrim(rtrim($row->quantity, '0'), '.') }}
                            </td>

                            <td>{{ $row->item?->unit }}</td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="alert alert-warning">

            {{ __('website.distribution_details_and_quantities_cannot_be_changed_after_completion') }}

        </div>

        <form method="POST"
              action="{{ route('dashboard.distributions.update', $distribution) }}">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>{{ __('website.notes') }}</label>

                <textarea name="notes"
                          class="form-control"
                          rows="5"
                          maxlength="5000">{{ old('notes', $distribution->notes) }}</textarea>

            </div>

            <button type="submit"
                    class="btn btn-primary">

                {{ __('website.save_changes') }}

            </button>

            <a href="{{ route('dashboard.distributions.show', $distribution) }}"
               class="btn btn-secondary">

                {{ __('website.cancel') }}

            </a>

        </form>

    </div>

</div>

@endsection