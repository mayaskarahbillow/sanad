@extends('layouts.dashboard.index')

@section('title', __('تعديل تصنيف مشروع'))

@section('content')

    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4" style="gap:12px;">
        <div>
            <h1 class="h3 font-weight-bold mb-1">
                {{ __('تعديل تصنيف مشروع') }}
            </h1>

            <p class="text-muted mb-0">
                {{ __('تعديل بيانات تصنيف المشروع في سند') }}
            </p>
        </div>

        <a class="btn btn-outline-primary"
           href="{{ route('dashboard.project-categories.index') }}">
            {{ __('العودة إلى التصنيفات') }}
        </a>
    </div>

    @include('dashboard.pages.roles._messages')

    <div class="card">
        <div class="card-body">

            <form method="POST"
                  action="{{ route('dashboard.project-categories.update', $category) }}">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name_ar">
                        {{ __('اسم التصنيف بالعربية') }}
                    </label>

                    <input type="text"
                           id="name_ar"
                           name="name_ar"
                           class="form-control @error('name_ar') is-invalid @enderror"
                           value="{{ old('name_ar', $category->name_ar) }}"
                           dir="rtl"
                           maxlength="255"
                           required>

                    @error('name_ar')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="name_en">
                        {{ __('اسم التصنيف بالإنجليزية') }}
                    </label>

                    <input type="text"
                           id="name_en"
                           name="name_en"
                           class="form-control @error('name_en') is-invalid @enderror"
                           value="{{ old('name_en', $category->name_en) }}"
                           dir="ltr"
                           maxlength="255"
                           required>

                    @error('name_en')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">
                        {{ __('الوصف') }}
                    </label>

                    <textarea id="description"
                              name="description"
                              class="form-control @error('description') is-invalid @enderror"
                              rows="4"
                              maxlength="2000">{{ old('description', $category->description) }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex flex-wrap mt-4" style="gap:8px;">

                    <button type="submit" class="btn btn-primary">
                        {{ __('حفظ التعديلات') }}
                    </button>

                    <a class="btn btn-outline-secondary"
                       href="{{ route('dashboard.project-categories.index') }}">
                        {{ __('إلغاء') }}
                    </a>

                </div>

            </form>

        </div>
    </div>

@endsection