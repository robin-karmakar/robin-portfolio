@php
$social = array_filter(config('portfolio.social'));
$photo = config('portfolio.profile_photo');
$hasPhoto = file_exists(public_path($photo));
$availability = config('portfolio.availability');

// "Robin Karmakar" → "Robin" ও "Karmakar"
$nameParts = explode(' ', config('portfolio.name'), 2);
$firstName = $nameParts[0];
$lastName = $nameParts[1] ?? '';
$cvFile = config('portfolio.cv_file');
$hasCv = file_exists(public_path($cvFile));    
@endphp

<section id="home" class="relative overflow-hidden">

    {{-- সাজসজ্জা (শুধু দৃশ্যমান, স্ক্রিন রিডার এড়িয়ে যায়) --}}
    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
        <svg class="absolute inset-0 h-full w-full" viewBox="0 0 1440 640" preserveAspectRatio="xMidYMid slice"
            fill="none">
            <path d="M-100 520 C 300 380, 600 640, 1000 460 S 1500 200, 1600 260" stroke="#C9A55C" stroke-opacity="0.35"
                stroke-width="1.5" />
            <path d="M-100 560 C 320 430, 620 680, 1020 500 S 1500 250, 1600 310" stroke="#C9A55C" stroke-opacity="0.18"
                stroke-width="1" />
            <path d="M900 -40 C 1000 120, 1200 80, 1500 -20" stroke="#C9A55C" stroke-opacity="0.25" stroke-width="1" />
        </svg>
        <div class="absolute -right-24 top-0 h-[26rem] w-[26rem] rounded-full bg-gold/10 blur-3xl"></div>
        <div class="dots absolute bottom-10 right-6 hidden h-32 w-32 opacity-60 lg:block"></div>
    </div>

    <div class="container-page relative grid items-center gap-10 py-12 lg:grid-cols-[1fr_auto] lg:py-20">

        {{-- ছবি: মোবাইলে উপরে, ডেস্কটপে ডানে --}}
        <div class="order-first flex justify-center lg:order-last lg:pr-8">
            <div class="drop-shadow-[0_0_30px_rgba(201,165,92,0.25)]">
                {{-- বাইরের ষড়ভুজ = গোল্ড বর্ডার --}}
                <div class="hex h-56 w-48 p-[3px] sm:h-72 sm:w-64 lg:h-80 lg:w-72"
                    style="background-image: linear-gradient(135deg, #F1DDA8, #C9A55C 50%, #6f5a2e);">
                    {{-- ভেতরের ষড়ভুজ = ছবি --}}
                    <div class="hex h-full w-full bg-surface">
                        @if ($hasPhoto)
                            <img src="{{ asset($photo) }}" alt="Portrait of {{ config('portfolio.name') }}" width="288"
                                height="320" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center font-heading text-5xl font-bold text-gold-light sm:text-6xl lg:text-7xl"
                                role="img" aria-label="Profile photo placeholder">
                                {{ config('portfolio.initials') }}<span class="text-gold">.</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- লেখা --}}
        <div class="text-center lg:text-left">

            @if ($availability['show'])
                <p
                    class="mb-3 mr-2 inline-flex items-center gap-2 rounded-full border border-gold/30 bg-surface px-4 py-1.5 text-sm">
                    <span class="h-2.5 w-2.5 rounded-full bg-green-500" aria-hidden="true"></span>
                    {{ $availability['text'] }}
                </p>
            @endif

            <p
                class="mb-4 inline-flex items-center gap-2 rounded-full border border-gold/30 bg-surface px-4 py-1.5 text-sm text-fg/90">
                {{ config('portfolio.greeting') }}
            </p>

            <h1 class="text-5xl font-bold leading-tight sm:text-6xl lg:text-7xl">
                {{ $firstName }} <span class="text-gold-gradient">{{ $lastName }}</span>
            </h1>

            <p
                class="mt-3 flex items-center justify-center gap-4 font-heading text-2xl font-semibold text-gold-light sm:text-3xl lg:justify-start">
                {{ config('portfolio.specialization') }} Developer
                <span class="hidden h-px w-24 bg-gold sm:block" aria-hidden="true"></span>
            </p>

            <p class="mx-auto mt-5 max-w-lg text-base text-fg/80 sm:text-lg lg:mx-0">
                {{ config('portfolio.intro') }}
            </p>

            <div class="mt-8 grid grid-cols-2 gap-3 sm:flex sm:flex-wrap sm:justify-center lg:justify-start">
                <a href="#projects" class="btn-primary">
                    Explore My Work <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
                <a href="#contact" class="btn-outline">
                    <x-icon name="mail" class="h-4 w-4" /> Contact Me
                </a>

                {{-- Shown only when the CV file exists in /public --}}
                @if ($hasCv)
                    <a href="{{ asset($cvFile) }}" target="_blank" rel="noopener noreferrer"
                       class="btn-outline col-span-2 border-gold-light! text-gold-light">
                        <x-icon name="download" class="h-4 w-4" /> Download CV
                    </a>
                @endif
            </div>

            {{-- সোশ্যাল আইকন: শুধু আসল URL থাকলে --}}
            @if (count($social))
                <ul class="mt-8 flex items-center justify-center gap-3 lg:justify-start">
                    @isset($social['github'])
                        <li><a href="{{ $social['github'] }}" target="_blank" rel="noopener noreferrer"
                                aria-label="GitHub profile" class="icon-circle"><x-icon name="github" /></a></li>
                    @endisset
                    @isset($social['linkedin'])
                        <li><a href="{{ $social['linkedin'] }}" target="_blank" rel="noopener noreferrer"
                                aria-label="LinkedIn profile" class="icon-circle"><x-icon name="linkedin" /></a></li>
                    @endisset
                    @isset($social['email'])
                        <li><a href="mailto:{{ $social['email'] }}" aria-label="Send an email" class="icon-circle"><x-icon
                                    name="mail" /></a></li>
                    @endisset
                    @isset($social['phone'])
                        <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $social['phone']) }}" aria-label="Call {{ $social['phone'] }}"
                                class="icon-circle"><x-icon name="phone-call" /></a></li>
                    @endisset
                </ul>
            @endif
        </div>
    </div>
</section>