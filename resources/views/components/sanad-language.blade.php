@php
    $languageRoute = request()->is('admin/*') ? 'admin.language' : (request()->is('user/*') ? 'user.language' : 'language');
    $nextLocale = app()->getLocale() === 'ar' ? 'en' : 'ar';
@endphp
<form method="POST" action="{{ route($languageRoute) }}" class="m-0">
    @csrf
    <input type="hidden" name="locale" value="{{ $nextLocale }}">
    <button type="submit" class="sanad-theme-button" style="background:var(--panel);color:var(--ink);border-color:var(--line);" aria-label="{{ __('اللغة') }}">
        {{ $nextLocale === 'en' ? 'English' : 'العربية' }}
    </button>
</form>
