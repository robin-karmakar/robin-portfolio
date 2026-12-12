@php
    $education = config('portfolio.education');
@endphp

<section id="education" class="border-t border-gold/10 py-16 lg:py-24">
    <div class="container-page">
        <h2 class="section-title">Education</h2>

        <p class="mt-4 max-w-xl text-fg/80">
            Always learning, because technology never stops growing.
        </p>

        {{-- Timeline: a thin gold line on the left with one dot per entry --}}
        <ol class="mt-10 space-y-6 border-l border-gold/30 pl-6 sm:pl-8">
            @foreach ($education as $item)
                <li class="relative">
                    {{-- Timeline dot --}}
                    <span
                        class="absolute -left-[1.875rem] top-7 h-3 w-3 rounded-full bg-gold ring-4 ring-base sm:-left-[2.375rem]"
                        aria-hidden="true"></span>

                    <div class="card-soft flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                        <div class="flex items-start gap-4">
                            <span
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-gold/40 text-gold-light">
                                <x-icon name="cap" class="h-6 w-6" />
                            </span>
                            <div>
                                <h3 class="text-xl font-semibold leading-snug">{{ $item['degree'] }}</h3>
                                <p class="mt-1 text-sm text-fg/75">{{ $item['institution'] }}</p>
                            </div>
                        </div>

                        <span class="badge self-start sm:self-center">{{ $item['period'] }}</span>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>