@php
$social = array_filter(config('portfolio.social'));
@endphp

<footer class="border-t border-gold/15 bg-base">
    <div
        class="container-page flex flex-col items-center gap-5 py-8 text-center md:flex-row md:justify-between md:text-left">

        <div class="flex flex-col items-center gap-2 md:flex-row md:gap-4">
            <a href="#home" class="font-heading text-3xl font-bold text-gold-light" aria-label="Back to top">
                {{ config('portfolio.initials') }}<span class="text-gold">.</span>
            </a>
            <p class="text-sm text-fg/80">
                {{ config('portfolio.name') }}
                <span class="text-muted">— {{ config('portfolio.specialization') }} Developer</span>
            </p>
        </div>

        <p class="text-sm text-muted">
            &copy; {{ date('Y') }} {{ config('portfolio.name') }}. All rights reserved.
        </p>

        <div class="flex items-center gap-3">
            @isset($social['github'])
                <a href="{{ $social['github'] }}" target="_blank" rel="noopener noreferrer" aria-label="GitHub profile"
                    class="icon-circle"><x-icon name="github" /></a>
            @endisset
            @isset($social['linkedin'])
                <a href="{{ $social['linkedin'] }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn profile"
                    class="icon-circle"><x-icon name="linkedin" /></a>
            @endisset
            @isset($social['email'])
                <a href="mailto:{{ $social['email'] }}" aria-label="Send an email" class="icon-circle"><x-icon
                        name="mail" /></a>
            @endisset
            @isset($social['phone'])
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $social['phone']) }}" aria-label="Call {{ $social['phone'] }}"
                    class="icon-circle"><x-icon name="phone-call" /></a>
            @endisset
            <a href="#home" aria-label="Back to top" class="icon-circle"><x-icon name="arrow-up" /></a>
        </div>
    </div>
</footer>