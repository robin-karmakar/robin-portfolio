@php
    $social = array_filter(config('portfolio.social'));

    // Shared styling for all form fields
    $field = 'mt-2 block w-full rounded-xl border border-gold/25 bg-surface px-4 py-3 text-sm text-fg placeholder:text-muted/70 transition focus:border-gold focus:outline-none focus:ring-1 focus:ring-gold';
    $label = 'text-sm font-medium text-fg/90';
    $error = 'mt-1.5 text-xs text-red-400';

    // Error paragraphs always exist (JavaScript fills them); hide when empty
    $hide = fn (string $name) => $errors->has($name) ? '' : 'hidden';
@endphp

<section id="contact" class="border-t border-gold/10 py-16 lg:py-24">
    <div class="container-page grid gap-12 lg:grid-cols-[1fr_1.2fr] lg:gap-16">

        {{-- Left: invitation and (optional) contact links --}}
        <div>
            <h2 class="section-title">Get In Touch</h2>

            <h3 class="mt-6 text-2xl font-semibold leading-snug sm:text-3xl">
                Let's Build Something Together.
            </h3>

            <p class="mt-4 max-w-md text-fg/80">
                Have an opportunity or a project in mind? Feel free to get in touch.
            </p>

            {{-- Only links that exist in config/portfolio.php are shown --}}
            @if (count($social))
                <ul class="mt-8 grid max-w-md gap-4 sm:grid-cols-2 lg:grid-cols-1">
                    @isset($social['email'])
                        <li>
                            <a href="mailto:{{ $social['email'] }}" class="card-soft flex items-center gap-4 p-4">
                                <span class="icon-circle shrink-0"><x-icon name="mail" /></span>
                                <span class="min-w-0">
                                    <span class="block text-sm font-semibold">Email</span>
                                    <span class="block truncate text-xs text-muted">{{ $social['email'] }}</span>
                                </span>
                            </a>
                        </li>
                    @endisset
                    @isset($social['phone'])
                        <li>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $social['phone']) }}" class="card-soft flex items-center gap-4 p-4">
                                <span class="icon-circle shrink-0"><x-icon name="phone-call" /></span>
                                <span class="min-w-0">
                                    <span class="block text-sm font-semibold">Phone</span>
                                    <span class="block truncate text-xs text-muted">{{ $social['phone'] }}</span>
                                </span>
                            </a>
                        </li>
                    @endisset                    
                    @isset($social['github'])
                        <li>
                            <a href="{{ $social['github'] }}" target="_blank" rel="noopener noreferrer" class="card-soft flex items-center gap-4 p-4">
                                <span class="icon-circle shrink-0"><x-icon name="github" /></span>
                                <span class="text-sm font-semibold">GitHub</span>
                            </a>
                        </li>
                    @endisset
                    @isset($social['linkedin'])
                        <li>
                            <a href="{{ $social['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="card-soft flex items-center gap-4 p-4">
                                <span class="icon-circle shrink-0"><x-icon name="linkedin" /></span>
                                <span class="text-sm font-semibold">LinkedIn</span>
                            </a>
                        </li>
                    @endisset
                </ul>
            @endif
        </div>

        {{-- Right: the form --}}
        <div>
            {{-- Messages shown by JavaScript (no page reload) --}}
            <div id="contact-status" class="mb-6 hidden rounded-xl border px-4 py-3 text-sm" tabindex="-1"></div>

            {{-- Messages from a normal (non-JavaScript) submit --}}
            @if (session('success'))
                <div role="status" class="mb-6 rounded-xl border border-gold/50 bg-gold/10 px-4 py-3 text-sm text-gold-light">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="mb-6 rounded-xl border border-red-400/50 bg-red-400/10 px-4 py-3 text-sm text-red-300">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any() && ! session('error'))
                <div role="alert" class="mb-6 rounded-xl border border-red-400/50 bg-red-400/10 px-4 py-3 text-sm text-red-300">
                    Please fix the highlighted fields and try again.
                </div>
            @endif

            <form id="contact-form" method="POST" action="{{ route('contact.send') }}" novalidate class="space-y-5">
                @csrf

                {{-- Honeypot: hidden from real visitors, bots fill it in --}}
                <div class="hidden" aria-hidden="true">
                    <label for="website">Leave this field empty</label>
                    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="{{ $label }}">Your Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="100"
                               autocomplete="name" placeholder="Your name" class="{{ $field }}"
                               aria-describedby="name-error" @error('name') aria-invalid="true" @enderror>
                        <p id="name-error" data-error-for="name" class="{{ $error }} {{ $hide('name') }}">{{ $errors->first('name') }}</p>
                    </div>

                    <div>
                        <label for="email" class="{{ $label }}">Your Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="150"
                               autocomplete="email" placeholder="you@example.com" class="{{ $field }}"
                               aria-describedby="email-error" @error('email') aria-invalid="true" @enderror>
                        <p id="email-error" data-error-for="email" class="{{ $error }} {{ $hide('email') }}">{{ $errors->first('email') }}</p>
                    </div>
                </div>

                <div>
                    <label for="subject" class="{{ $label }}">Subject</label>
                    <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required maxlength="150"
                           placeholder="What is this about?" class="{{ $field }}"
                           aria-describedby="subject-error" @error('subject') aria-invalid="true" @enderror>
                    <p id="subject-error" data-error-for="subject" class="{{ $error }} {{ $hide('subject') }}">{{ $errors->first('subject') }}</p>
                </div>

                <div>
                    <label for="message" class="{{ $label }}">Your Message</label>
                    <textarea id="message" name="message" rows="6" required minlength="10" maxlength="3000"
                              placeholder="Write your message here..." class="{{ $field }} resize-y"
                              aria-describedby="message-error" @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>
                    <p id="message-error" data-error-for="message" class="{{ $error }} {{ $hide('message') }}">{{ $errors->first('message') }}</p>
                </div>

                <button type="submit" data-submit
                        class="btn-primary w-full cursor-pointer active:scale-95 disabled:cursor-not-allowed disabled:opacity-70 sm:w-auto">
                    {{-- Spinner: shown only while sending --}}
                    <svg data-spinner class="hidden h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"/>
                        <path d="M4 12a8 8 0 0 1 8-8" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                    </svg>
                    <span data-label>Send Message</span>
                    <x-icon data-arrow name="arrow-right" class="h-4 w-4" />
                </button>
            </form>
        </div>
    </div>
</section>