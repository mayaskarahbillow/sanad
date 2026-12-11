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
    <label>{{ __('website.project_category') }}</label>

    <select name="project_category_id" class="form-control" required>
        <option value="">{{ __('website.select_a_category') }}</option>

        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('project_category_id', $project?->project_category_id) == $category->id)>
                {{ app()->getLocale() === 'ar' ? $category->name_ar : $category->name_en }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group mb-3">
    <label>{{ __('website.project_name_in_arabic') }}</label>
    <input type="text" name="name_ar" class="form-control"
           value="{{ old('name_ar', $project?->name_ar) }}"
           maxlength="255" required>
</div>

<div class="form-group mb-3">
    <label>{{ __('website.project_name_in_english') }}</label>
    <input type="text" name="name_en" class="form-control"
           value="{{ old('name_en', $project?->name_en) }}"
           maxlength="255" required>
</div>

<div class="form-group mb-3">
    <label>{{ __('website.description') }}</label>
    <textarea name="description" class="form-control"
              rows="4">{{ old('description', $project?->description) }}</textarea>
</div>

<div class="form-group mb-3">
    <label>{{ __('website.location') }}</label>
    <input type="text" name="location" class="form-control"
           maxlength="255"
           value="{{ old('location', $project?->location) }}">
</div>

<div class="form-group mb-3">
    <label>{{ __('website.budget') }}</label>
    <input type="number" name="budget" class="form-control"
           min="0" step="0.01" max="9999999999999.99"
           value="{{ old('budget', $project?->budget) }}">
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label>{{ __('website.start_date') }}</label>
        <input type="date" name="start_date" class="form-control"
               value="{{ old('start_date', $project?->start_date?->format('Y-m-d')) }}">
    </div>

    <div class="col-md-6 mb-3">
        <label>{{ __('website.end_date') }}</label>
        <input type="date" name="end_date" class="form-control"
               value="{{ old('end_date', $project?->end_date?->format('Y-m-d')) }}">
    </div>
</div>

<button type="submit" class="btn btn-primary">
    {{ __('website.save') }}
</button>

<a href="{{ route('dashboard.projects.index') }}"
   class="btn btn-secondary">
    {{ __('website.cancel') }}
</a>