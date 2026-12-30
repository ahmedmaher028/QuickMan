<div {{ $attributes->merge(['class' => 'language-switcher']) }} role="group" aria-label="{{ __('common.language') }}">
    <a href="{{ route('locale.switch', 'en') }}" class="locale-option {{ app()->getLocale() === 'en' ? 'is-active' : '' }}" hreflang="en" lang="en" @if(app()->getLocale() === 'en') aria-current="true" @endif>{{ __('common.locale_en') }}</a>
    <a href="{{ route('locale.switch', 'ar') }}" class="locale-option {{ app()->getLocale() === 'ar' ? 'is-active' : '' }}" hreflang="ar" lang="ar" @if(app()->getLocale() === 'ar') aria-current="true" @endif>{{ __('common.locale_ar') }}</a>
</div>
