<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SANAD | {{ app()->getLocale() === 'ar' ? 'الصفحة الرئيسية' : 'Home' }}</title>
    <script src="{{ asset('js/sanad-theme.js') }}"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/sanad.css') }}">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body.sanad-home {
            margin: 0;
            min-height: 100vh;
            min-height: 100dvh;
            background: var(--page);
            color: var(--ink);
            display: grid;
            place-items: center;
            padding: 16px;
        }
        .home-card {
            width: min(100%, 460px);
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: clamp(16px, 3vh, 28px) clamp(18px, 5vw, 34px);
            text-align: center;
            box-shadow: 0 6px 24px #00000008;
        }
        .home-toolbar {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }
        .home-toolbar form { margin: 0; }
        .home-toolbar .sanad-theme-button {
            font-size: 13px;
            min-height: 34px;
            line-height: 1.35;
            padding: 7px 13px;
            background: var(--page);
            color: var(--ink);
            border: 1px solid var(--line);
        }
        .home-toolbar .sanad-theme-button:hover { border-color: var(--aqua-dark); }
        .home-logo {
            display: block;
            width: 220px;
            height: clamp(105px, 20vh, 165px);
            max-width: 100%;
            object-fit: contain;
            margin: 0 auto;
        }
        
        .home-title {
            margin: 10px 0 20px;
            font-size: clamp(17px, 3.5vw, 20px);
            line-height: 1.5;
            font-weight: 700;
            color: var(--primary);
        }
        .home-buttons {
            display: grid;
            gap: 9px;
        }
        .home-buttons .home-button {
            display: block;
            padding: 10px 14px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 15px;
            line-height: 1.5;
            font-weight: 700;
            text-decoration: none;
            text-align: center;
        }
        .home-buttons .home-primary {
            background: var(--olive);
            color: #fff;
        }
        .home-buttons .home-secondary {
            background: var(--aqua-dark);
            color: #fff;
        }
        .home-buttons .home-admin {
            background: var(--panel);
            color: var(--primary);
            border-color: var(--primary);
        }
        .home-buttons .home-primary:hover { background: var(--olive-dark); }
        .home-buttons .home-secondary:hover { background: #11696b; }
        .home-buttons .home-admin:hover { background: var(--accent); }
        .home-buttons a:focus-visible, .home-toolbar button:focus-visible {
            outline: 3px solid var(--aqua-dark);
            outline-offset: 2px;
        }
        .home-services {
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid var(--line);
        }
        .home-services h2 {
            font-size: 16px;
            line-height: 1.4;
            color: var(--primary);
            margin: 0 0 8px;
        }
        .home-service-list {
            display: grid;
            gap: 4px;
            list-style: none;
            padding: 0;
            margin: 0;
            font-size: 14px;
            line-height: 1.45;
            color: var(--muted);
        }
        @media (max-height: 650px) {
            body.sanad-home { padding: 10px; }
            .home-card { padding-top: 12px; padding-bottom: 12px; }
            .home-toolbar { margin-bottom: 8px; }
            .home-logo { height: clamp(80px, 17vh, 105px); }
            .home-title { margin: 8px 0 12px; }
            .home-buttons { gap: 7px; }
            .home-buttons .home-button { padding: 8px 12px; }
            .home-services { margin-top: 12px; padding-top: 10px; }
            .home-service-list { gap: 2px; }
        }
    </style>
</head>
<body class="sanad-home">
    <main class="home-card" aria-labelledby="home-title">
        <header class="home-toolbar">
            <form method="POST" action="{{ route('language') }}">
                @csrf
                <input type="hidden" name="locale" value="{{ app()->getLocale() === 'ar' ? 'en' : 'ar' }}">
                <button type="submit" class="sanad-theme-button">
                    {{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}
                </button>
            </form>
            <button type="button" class="sanad-theme-button" data-theme-toggle
                    data-light-label="{{ app()->getLocale() === 'ar' ? '☀ الوضع النهاري' : '☀ Light Mode' }}"
                    data-dark-label="{{ app()->getLocale() === 'ar' ? '☾ الوضع الليلي' : '☾ Dark Mode' }}">
                {{ app()->getLocale() === 'ar' ? '☾ الوضع الليلي' : '☾ Dark Mode' }}
            </button>
        </header>

        <img class="home-logo" src="{{ asset('images/logo-sanad.png') }}" alt="سند | SANAD">
        <h1 id="home-title" class="home-title">
            {{ app()->getLocale() === 'ar' ? 'منصة إدارة المساعدات الإنسانية' : 'Humanitarian Aid Management Platform' }}
        </h1>

        <nav class="home-buttons" aria-label="{{ app()->getLocale() === 'ar' ? 'الحسابات' : 'Accounts' }}">
            <a class="home-button home-primary" href="{{ url('/user/login') }}">
                {{ app()->getLocale() === 'ar' ? 'تسجيل دخول المستخدمين' : 'User Login' }}
            </a>
            <a class="home-button home-secondary" href="{{ url('/user/register') }}">
                {{ app()->getLocale() === 'ar' ? 'إنشاء حساب' : 'Create Account' }}
            </a>
            <a class="home-button home-admin" href="{{ url('/admin/login') }}">
                {{ app()->getLocale() === 'ar' ? 'تسجيل دخول الإدارة' : 'Admin Login' }}
            </a>
        </nav>

        <section class="home-services" aria-labelledby="services-title">
            <h2 id="services-title">{{ app()->getLocale() === 'ar' ? 'خدمات سند' : 'SANAD Services' }}</h2>
            <ul class="home-service-list">
                <li>{{ app()->getLocale() === 'ar' ? 'المساعدات الإنسانية' : 'Humanitarian Aid' }}</li>
                <li>{{ app()->getLocale() === 'ar' ? 'التبرعات' : 'Donations' }}</li>
                <li>{{ app()->getLocale() === 'ar' ? 'المشاريع الإنسانية' : 'Humanitarian Projects' }}</li>
            </ul>
        </section>
    </main>
</body>
</html>
