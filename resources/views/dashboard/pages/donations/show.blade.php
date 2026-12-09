@extends('layouts.dashboard.index')

@section('title', __('تفاصيل التبرع'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">{{ __('تفاصيل التبرع') }}</h3>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered">

                <tr>
                    <th>{{ __('المتبرع') }}</th>
                    <td>{{ $donation->donor?->name ?? '-' }}</td>
                </tr>

                <tr>
                    <th>{{ __('المشروع') }}</th>
                    <td>
                        {{ $donation->project?->name
                            ?? $donation->project?->title
                            ?? '-' }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('نوع التبرع') }}</th>
                    <td>
                        {{ $donation->type === 'cash'
                            ? __('نقدي')
                            : __('عيني') }}
                    </td>
                </tr>

                @if($donation->type === 'cash')

                    <tr>
                        <th>{{ __('المبلغ') }}</th>
                        <td>{{ $donation->amount }}</td>
                    </tr>

                    <tr>
                        <th>{{ __('العملة') }}</th>
                        <td>{{ $donation->currency }}</td>
                    </tr>

                @else

                    <tr>
                        <th>{{ __('اسم المادة') }}</th>
                        <td>{{ $donation->item_name }}</td>
                    </tr>

                    <tr>
                        <th>{{ __('الكمية') }}</th>
                        <td>{{ $donation->quantity }}</td>
                    </tr>

                    <tr>
                        <th>{{ __('الوحدة') }}</th>
                        <td>{{ $donation->unit }}</td>
                    </tr>

                @endif

                <tr>
                    <th>{{ __('تاريخ التبرع') }}</th>
                    <td>
                        {{ $donation->donation_date?->format('Y-m-d') }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('الملاحظات') }}</th>
                    <td>{{ $donation->notes ?? '-' }}</td>
                </tr>

            </table>

        </div>

        @can('donations.update')

            <a href="{{ route('dashboard.donations.edit', $donation) }}"
               class="btn btn-warning">
                {{ __('تعديل') }}
            </a>

        @endcan

        <a href="{{ route('dashboard.donations.index') }}"
           class="btn btn-secondary">
            {{ __('رجوع') }}
        </a>

    </div>

</div>

@endsection