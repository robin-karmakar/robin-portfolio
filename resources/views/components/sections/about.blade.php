@php
    $about = config('portfolio.about');
@endphp

<section id="about" class="border-t border-gold/10 py-16 lg:py-24">
    <div class="container-page grid gap-12 lg:grid-cols-[1.4fr_1fr] lg:gap-0">

        {{-- বাঁয়ে: লেখা ও প্রজেক্ট মিনি-কার্ড --}}
        <div class="lg:pr-12">
            <h2 class="section-title">About Me</h2>

            <div class="mt-6 max-w-xl space-y-4 text-fg/80">
                @foreach ($about['paragraphs'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            <ul class="mt-8 grid gap-4 sm:grid-cols-3">
                @foreach ($about['projects'] as $project)
                    <li class="card-soft flex flex-col items-center p-4 text-center">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-gold/10 text-gold-light">
                            <x-icon :name="$project['icon']" class="h-5 w-5" />
                        </span>
                        <span class="mt-3 font-heading font-semibold">{{ $project['name'] }}</span>
                        @if ($project['status'])
                            <span class="badge mt-2">{{ $project['status'] }}</span>
                        @endif
                        <span class="mt-2 text-xs text-muted">{{ $project['summary'] }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- ডানে: ফোকাস এলাকা --}}
        <ul class="flex flex-col justify-center gap-8 lg:border-l lg:border-gold/30 lg:pl-12">
            @foreach ($about['focus'] as $item)
                <li class="flex items-start gap-5">
                    <span
                        class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full border border-gold text-gold-light shadow-glow">
                        <x-icon :name="$item['icon']" class="h-6 w-6" />
                    </span>
                    <div>
                        <h3 class="text-lg font-semibold leading-snug">{{ $item['label'] }}</h3>
                        <p class="mt-1 text-sm text-muted">{{ $item['description'] }}</p>
                    </div>
                </li>
            @endforeach
        </ul>

    </div>
</section>