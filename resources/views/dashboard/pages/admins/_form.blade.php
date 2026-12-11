@csrf
@if($admin->exists) @method('PUT') @endif
<div class="form-group">
    <label for="name">{{ __('website.name') }}</label>
    <input class="form-control" id="name" name="name" value="{{ old('name', $admin->name) }}" maxlength="255" required>
    @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
</div>
@if(!$admin->exists)
    <div class="form-group">
        <label for="email">{{ __('website.email') }}</label>
        <input type="email" class="form-control" dir="ltr" id="email" name="email" value="{{ old('email') }}" maxlength="255" required>
        @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label for="password">{{ __('website.temporary_password') }}</label>
        <input type="password" class="form-control" id="password" name="password" minlength="12" maxlength="72" autocomplete="new-password" required>
        <small class="text-muted">{{ __('website.at_least_12_characters_including_upper_and_lowercase_letters_numbers_a') }}</small>
        @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label for="password_confirmation">{{ __('website.confirm_password') }}</label>
        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
    </div>
@else
    <div class="form-group"><label>{{ __('website.email') }}</label><div dir="ltr" style="text-align:start;">{{ $admin->email }}</div></div>
@endif
<button class="btn btn-primary" type="submit">{{ __('website.save') }}</button>
<a class="btn btn-outline-primary" href="{{ route('dashboard.admins.index') }}">{{ __('website.cancel') }}</a>
