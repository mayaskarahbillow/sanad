<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SANAD | {{ request()->routeIs('login') ? __('Log in') : (request()->routeIs('register') ? __('Register') : __('أمان الحساب')) }}</title>
    <script src="{{ asset('js/sanad-theme.js') }}"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/sanad.css') }}">
    <style>
        .sanad-auth-shell {
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
            place-items: center;
            padding: 16px;
        }
        .sanad-auth-frame { width: 100%; max-width: 460px; }
        .sanad-auth-toolbar {
            display: flex; justify-content: center; align-items: center;
            flex-wrap: wrap; gap: 8px; margin-bottom: 10px;
        }
        .sanad-auth-toolbar .sanad-theme-button {
            background: var(--page); color: var(--ink); border-color: var(--line);
        }
        .sanad-auth-brand { text-align: center; margin-bottom: 12px; }
        .sanad-auth-logo {
            display: block; width: 180px; height: clamp(82px, 15vh, 128px);
            max-width: 100%; object-fit: contain; margin: 0 auto;
            background: transparent;
        }
        .sanad-auth-name { color: var(--primary); font-size: 16px; font-weight: 700; margin-top: 5px; }
        .sanad-auth-context { color: var(--muted); font-size: 13px; margin-top: 2px; }
        .sanad-auth-frame .sanad-guest-card { padding: clamp(16px, 3vh, 24px); }
        .sanad-auth-title { font-size: 20px; font-weight: 700; color: var(--primary); text-align: center; margin-bottom: 14px; }
        .sanad-auth-form { display: grid; gap: 12px; }
        .sanad-auth-form label { color: var(--ink); }
        .sanad-auth-form input:not([type="checkbox"]) { min-height: 42px; width: 100%; }
        .sanad-auth-form input[type="checkbox"] { accent-color: var(--olive); }
        .sanad-auth-form .sanad-auth-submit {
            display: block; width: 100%; min-height: 42px;
            padding: 9px 14px; border: 1px solid var(--olive);
            border-radius: 9px; background: var(--olive); color: #fff;
            font-size: 15px; font-weight: 700; text-align: center;
            text-transform: none; letter-spacing: normal;
        }
        .sanad-auth-form .sanad-auth-submit:hover { background: var(--olive-dark); color: #fff; }
        .sanad-auth-form .sanad-auth-secondary {
            display: block; border: 1px solid var(--aqua-dark);
            border-radius: 9px; padding: 9px 14px; text-align: center;
            font-size: 14px; font-weight: 700; color: #fff; background: var(--aqua-dark);
        }
        .sanad-auth-form .sanad-auth-secondary:hover { background: #11696b; color: #fff; }
        .sanad-auth-form .sanad-auth-link { text-align: center; font-size: 13px; color: var(--primary); text-decoration: underline; }
        .sanad-auth-frame :is(a,button,input):focus-visible { outline: 2px solid var(--aqua-dark); outline-offset: 2px; }
        .sanad-auth-frame .text-red-600 { color: #b91c1c; }
        html[data-theme="dark"] .sanad-auth-frame .text-red-600 { color: #fca5a5; }
        .sanad-auth-footer { color: var(--muted); text-align: center; font-size: 12px; margin-top: 12px; }
    </style>
</head>
<body class="sanad-guest antialiased">
    <main class="sanad-auth-shell">
        <div class="sanad-auth-frame">
            <div class="sanad-auth-toolbar">
                <x-sanad-language />
                <button type="button" class="sanad-theme-button" data-theme-toggle data-light-label="{{ __('☀ الوضع النهاري') }}" data-dark-label="{{ __('☾ الوضع الليلي') }}">{{ __('الوضع الليلي') }}</button>
            </div>
            <div class="sanad-auth-brand">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('images/logo-sanad.png') }}" alt="SANAD | سند" class="sanad-auth-logo">
                </a>
                <p class="sanad-auth-name">{{ __('منصة إدارة المساعدات الإنسانية') }}</p>
                <p class="sanad-auth-context">{{ request()->is('admin/*') ? __('حسابات الإدارة') : __('حسابات المستخدمين') }}</p>
            </div>
            <div class="sanad-guest-card shadow-sm">
                {{ $slot }}
            </div>
            <p class="sanad-auth-footer">SANAD &middot; {{ __('معًا لدعم العمل الإنساني') }}</p>
        </div>
    </main>
    <script src="{{ asset('js/password-toggle.js') }}" defer></script>
</body>
</html>
