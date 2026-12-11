@php
    $priorityLabels = [
        'low' => __('website.low'),
        'normal' => __('website.normal'),
        'high' => __('website.high'),
        'urgent' => __('website.urgent'),
    ];
@endphp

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

    <label>{{ __('website.beneficiary') }}</label>

    <select name="beneficiary_id"
            class="form-control" required>

        <option value="">
            {{ __('website.select_a_beneficiary') }}
        </option>

        @foreach($beneficiaries as $beneficiary)

            <option value="{{ $beneficiary->id }}"
                @selected(old('beneficiary_id', $aidRequest?->beneficiary_id) == $beneficiary->id)>
                {{ $beneficiary->full_name }}
            </option>

        @endforeach

    </select>

</div>

<div class="form-group mb-3">

    <label>{{ __('website.project') }}</label>

    <select name="project_id"
            class="form-control" required>

        <option value="">
            {{ __('website.select_a_project') }}
        </option>

        @foreach($projects as $project)

            <option value="{{ $project->id }}"
                @selected(old('project_id', $aidRequest?->project_id) == $project->id)>

                {{ app()->getLocale() === 'en'
                    ? ($project->name_en ?? $project->name_ar)
                    : $project->name_ar }}

            </option>

        @endforeach

    </select>

</div>

<div class="form-group mb-3">

    <label>{{ __('website.request_title') }}</label>

    <input type="text"
           name="title"
           class="form-control"
           maxlength="255"
           value="{{ old('title', $aidRequest?->title) }}"
           required>

</div>

<div class="form-group mb-3">

    <label>{{ __('website.details_of_requested_assistance') }}</label>

    <textarea name="description"
              class="form-control"
              rows="5"
              maxlength="5000"
              required>{{ old('description', $aidRequest?->description) }}</textarea>

</div>

<div class="form-group mb-3">

    <label>{{ __('website.request_date') }}</label>

    <input type="date"
           name="request_date"
           class="form-control"
           max="{{ now()->toDateString() }}"
           value="{{ old('request_date', $aidRequest?->request_date?->format('Y-m-d') ?? now()->toDateString()) }}"
           required>

</div>

<div class="form-group mb-3">

    <label>{{ __('website.priority') }}</label>

    <select name="priority"
            class="form-control" required>

        @foreach($priorities as $priority)

            <option value="{{ $priority }}"
                @selected(old('priority', $aidRequest?->priority ?? 'normal') === $priority)>
                {{ $priorityLabels[$priority] }}
            </option>

        @endforeach

    </select>

</div>

<div class="form-group mb-3">

    <label>{{ __('website.notes') }}</label>

    <textarea name="notes"
              class="form-control"
              rows="4"
              maxlength="5000">{{ old('notes', $aidRequest?->notes) }}</textarea>

</div>

<button type="submit" class="btn btn-primary">
    {{ __('website.save') }}
</button>

<a href="{{ route('dashboard.aid-requests.index') }}"
   class="btn btn-secondary">
    {{ __('website.cancel') }}
</a>