@php
$links = [
    'Home' => '#home',
    'About' => '#about',
    'Skills' => '#skills',
    'Projects' => '#projects',
    'Education' => '#education',
    'Contact' => '#contact',
];
$cvFile = config('portfolio.cv_file');
$hasCv = file_exists(public_path($cvFile));
@endphp

<header class="sticky top-0 z-50 border-b border-gold/15 bg-base/85 backdrop-blur">
    <nav class="container-page flex h-16 items-center justify-between" aria-label="Main navigation">

        {{-- Logo --}}
        <a href="#home" class="font-heading text-2xl font-bold text-gold-light" aria-label="Go to top">
            {{ config('portfolio.initials') }}<span class="text-gold">.</span>
        </a>

        {{-- Desktop links --}}
        <ul class="hidden items-center gap-8 md:flex">
            @foreach ($links as $label => $href)
                <li><a href="{{ $href }}" data-nav-link class="nav-link">{{ $label }}</a></li>
            @endforeach
        </ul>

        <div class="flex items-center gap-3">
            {{-- CV button: only when the PDF exists. Opens the PDF in a new tab. --}}
            @if ($hasCv)
                <a href="{{ asset($cvFile) }}" target="_blank" rel="noopener noreferrer"
                    class="btn-outline hidden px-5! py-2! md:inline-flex">
                    <x-icon name="download" class="h-4 w-4" /> Download CV
                </a>
            @endif

            {{-- Mobile menu button --}}
            <button type="button" id="menu-toggle"
                class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-gold/40 text-gold-light md:hidden"
                aria-controls="mobile-menu" aria-expanded="false" aria-label="Toggle menu">
                <x-icon name="menu" id="icon-open" class="h-5 w-5" />
                <x-icon name="close" id="icon-close" class="hidden h-5 w-5" />
            </button>
        </div>
    </nav>

    {{-- Mobile menu panel --}}
    <div id="mobile-menu" class="hidden border-t border-gold/15 bg-base md:hidden">
        <ul class="container-page flex flex-col items-start py-3">
            @foreach ($links as $label => $href)
                <li class="py-2"><a href="{{ $href }}" data-nav-link class="nav-link text-[1rem]">{{ $label }}</a></li>
            @endforeach
            @if ($hasCv)
                <li class="w-full py-3">
                    <a href="{{ asset($cvFile) }}" target="_blank" rel="noopener noreferrer" class="btn-outline w-full">
                        <x-icon name="download" class="h-4 w-4" /> Download CV
                    </a>
                </li>
            @endif
        </ul>
    </div>
</header>