@props(['guard', 'dashboard'])
@php($account = auth($guard)->user())
<x-guest-layout>
    <h2 class="text-xl font-bold mb-4">{{ __('المصادقة الثنائية') }}</h2>
    @if (!$account->two_factor_secret)
        <p class="mb-4">{{ __('المصادقة الثنائية غير مفعلة.') }}</p>
        <form method="POST" action="{{ route('two-factor.enable') }}">
            @csrf
            <x-primary-button>{{ __('تفعيل المصادقة الثنائية') }}</x-primary-button>
        </form>
    @elseif (!$account->two_factor_confirmed_at)
        <p class="mb-4">{{ __('امسح رمز QR باستخدام تطبيق المصادقة.') }}</p>
        <div class="p-4 bg-white flex justify-center">{!! $account->twoFactorQrCodeSvg() !!}</div>
        <form method="POST" action="{{ route('two-factor.confirm') }}">
            @csrf
            <x-input-label for="code" :value="__('رمز التحقق')" />
            <x-text-input id="code" name="code" type="text" class="block mt-1 w-full" inputmode="numeric" autocomplete="one-time-code" maxlength="6" required />
            <x-input-error :messages="$errors->confirmTwoFactorAuthentication->get('code')" class="mt-2" />
            <x-primary-button class="mt-4">{{ __('تأكيد التفعيل') }}</x-primary-button>
        </form>
    @else
        <p class="text-green-600 font-bold mb-4">{{ __('المصادقة الثنائية مفعلة بنجاح.') }}</p>
        <h3 class="font-bold mb-2">{{ __('رموز الاسترداد') }}</h3>
        <p class="mb-4 text-sm">{{ __('احتفظ بهذه الرموز في مكان آمن.') }}</p>
        <div class="bg-gray-100 text-gray-900 p-4 rounded" style="color:#24332c !important;">
            @foreach ($account->recoveryCodes() as $code)
                <p class="font-mono" dir="ltr">{{ $code }}</p>
            @endforeach
        </div>
    @endif
    @if ($guard === 'web' && $account->two_factor_secret)
        <form method="POST" action="{{ route('two-factor.disable') }}" class="mt-4">
            @csrf @method('DELETE')
            <x-danger-button>{{ __('تعطيل المصادقة الثنائية') }}</x-danger-button>
        </form>
    @endif
    <a href="{{ route($dashboard) }}" class="block mt-4 text-sm underline">{{ __('العودة إلى لوحة التحكم') }}</a>
    <form method="POST" action="{{ route('logout') }}" class="mt-3">
        @csrf
        <x-secondary-button type="submit">{{ __('تسجيل الخروج') }}</x-secondary-button>
    </form>
</x-guest-layout>
