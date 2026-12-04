<x-guest-layout>
    <h2 class="text-xl font-bold mb-4">{{ __('التحقق بخطوتين') }}</h2>
    <p class="mb-4 text-sm text-gray-600">{{ __('أدخل رمز التحقق من تطبيق المصادقة.') }}</p>
    <form method="POST" action="{{ route('two-factor.login') }}">
        @csrf
        <x-input-label for="code" :value="__('رمز التحقق')" />
        <x-text-input id="code" name="code" type="text" class="block mt-1 w-full" inputmode="numeric" autocomplete="one-time-code" maxlength="6" required />
        <x-input-error :messages="$errors->get('code')" class="mt-2" />
        <x-primary-button class="mt-4">{{ __('تحقق') }}</x-primary-button>
    </form>
    <hr class="my-6">
    <p class="mb-4 text-sm text-gray-600">{{ __('يمكنك استخدام رمز الاسترداد عند فقدان الوصول إلى تطبيق المصادقة.') }}</p>
    <form method="POST" action="{{ route('two-factor.login') }}">
        @csrf
        <x-input-label for="recovery_code" :value="__('رمز الاسترداد')" />
        <x-text-input id="recovery_code" name="recovery_code" type="text" class="block mt-1 w-full" autocomplete="off" required />
        <x-input-error :messages="$errors->get('recovery_code')" class="mt-2" />
        <x-primary-button class="mt-4">{{ __('استخدام رمز الاسترداد') }}</x-primary-button>
    </form>
</x-guest-layout>
