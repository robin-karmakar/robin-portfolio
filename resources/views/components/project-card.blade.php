@props(['project'])

@php
    // Find a screenshot in public/images/projects/ by file name (without extension)
    $findImage = function (string $name) {
        foreach (['webp', 'jpg', 'jpeg', 'png'] as $ext) {
            $path = "images/projects/{$name}.{$ext}";
            if (file_exists(public_path($path))) {
                return $path;
            }
        }
        return null;
    };

    // 'phone' = two phones side by side, anything else = one direct landscape image
    $isPhones = ($project['frame'] ?? '') === 'phone';

    // Soft glow color behind the preview (falls back to gold)
    $accent = $project['accent'] ?? 'rgba(201,165,92,0.16)';

    if ($isPhones) {
        // Two screenshots: {slug}-1 and {slug}-2
        $phones = [
            ['image' => $findImage($project['slug'] . '-1'), 'classes' => '-rotate-6 z-0 group-hover:-translate-x-1', 'label' => 1],
            ['image' => $findImage($project['slug'] . '-2'), 'classes' => 'rotate-6 z-10 mt-4 group-hover:translate-x-1', 'label' => 2],
        ];
    } else {
        // One screenshot: {slug}
        $image = $findImage($project['slug']);
    }
@endphp

<article
    class="group card-soft flex h-full flex-col overflow-hidden hover:-translate-y-1 hover:shadow-glow motion-reduce:transform-none">

    {{-- Preview area: same fixed height on every card so the content below lines up --}}
    <div class="relative h-80 overflow-hidden border-b border-gold/20 bg-base sm:h-88"
        style="background-image: radial-gradient(circle at 50% 30%, {{ $accent }}, transparent 70%);">

        @if ($isPhones)
            {{-- Two phones, side by side, slightly overlapping --}}
            <div class="flex h-full items-center justify-center -space-x-5 px-4 py-4">
                @foreach ($phones as $phone)
                    <div
                        class="{{ $phone['classes'] }} relative aspect-[9/19] w-[7.5rem] shrink-0 rounded-[1.5rem] border-2 border-gold/60 bg-surface p-1 shadow-[0_12px_30px_rgba(0,0,0,0.65)] transition duration-300 motion-reduce:transition-none sm:w-[8.5rem]">

                        {{-- Notch --}}
                        <span class="absolute left-1/2 top-2 z-10 h-2.5 w-10 -translate-x-1/2 rounded-full bg-base"
                            aria-hidden="true"></span>

                        {{-- Screen --}}
                        <div class="flex h-full w-full items-center justify-center overflow-hidden rounded-[1.2rem] bg-base">
                            @if ($phone['image'])
                                {{-- object-contain: the whole screenshot is visible, never cropped or stretched --}}
                                <img src="{{ asset($phone['image']) }}"
                                    alt="{{ $project['name'] }} app screenshot {{ $phone['label'] }}" width="360" height="760"
                                    loading="lazy" class="h-full w-full object-contain">
                            @else
                                <div class="flex flex-col items-center gap-2 px-2 text-center" role="img"
                                    aria-label="{{ $project['name'] }} screenshot {{ $phone['label'] }} placeholder">
                                    <span
                                        class="flex h-9 w-9 items-center justify-center rounded-full border border-gold/40 text-gold-light">
                                        <x-icon :name="$project['icon']" class="h-4 w-4" />
                                    </span>
                                    <span class="text-[10px] leading-tight text-muted">Screenshot<br>coming soon</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            {{-- Direct landscape screenshot, no device or browser frame --}}
            <div class="flex h-full w-full items-center justify-center">
                @if ($image)
                    <img src="{{ asset($image) }}" alt="{{ $project['name'] }} website screenshot" width="1200" height="675"
                        loading="lazy" class="h-full w-full object-contain">
                @else
                    <div class="flex flex-col items-center gap-2 px-3 text-center" role="img"
                        aria-label="{{ $project['name'] }} screenshot placeholder">
                        <span
                            class="flex h-12 w-12 items-center justify-center rounded-full border border-gold/40 text-gold-light">
                            <x-icon :name="$project['icon']" class="h-6 w-6" />
                        </span>
                        <span class="text-xs text-muted">Screenshot coming soon</span>
                    </div>
                @endif
            </div>
        @endif

        {{-- Status badge (always visible above the preview) --}}
        @if ($project['status'])
            <span
                class="absolute right-3 top-3 z-20 rounded-full bg-gold px-3 py-1 text-xs font-semibold text-base shadow-soft">
                {{ $project['status'] }}
            </span>
        @endif
    </div>

    {{-- Content --}}
    <div class="flex flex-1 flex-col p-5 sm:p-6">

        <div class="flex flex-wrap items-center gap-3">
            <h3 class="text-2xl font-semibold">{{ $project['name'] }}</h3>
            <span class="badge">{{ $project['category'] }}</span>
        </div>

        <p class="mt-1 text-sm font-semibold text-gold-light">{{ $project['type'] }}</p>

        <p class="mt-3 text-sm text-fg/80">{{ $project['description'] }}</p>

        <ul class="mt-4 space-y-1.5 text-sm text-fg/75">
            @foreach ($project['features'] as $feature)
                <li class="flex items-start gap-2">
                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-gold" aria-hidden="true"></span>
                    {{ $feature }}
                </li>
            @endforeach
        </ul>

        <ul class="mt-5 flex flex-wrap gap-2" aria-label="Technologies used">
            @foreach ($project['tech'] as $tech)
                <li class="badge">{{ $tech }}</li>
            @endforeach
        </ul>

        {{-- Buttons: each one appears only when its link exists --}}
        @if ($project['github'] || $project['demo'] || $project['download'])
            <div class="mt-auto flex flex-wrap gap-3 pt-6">
                @if ($project['github'])
                    <a href="{{ $project['github'] }}" target="_blank" rel="noopener noreferrer" class="btn-outline px-5! py-2!"
                        aria-label="{{ $project['name'] }} on GitHub">
                        <x-icon name="github" class="h-4 w-4" /> GitHub
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                @endif

                @if ($project['demo'])
                    <a href="{{ $project['demo'] }}" target="_blank" rel="noopener noreferrer" class="btn-primary px-5! py-2!">
                        Live Demo <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                @endif

                @if ($project['download'])
                    <a href="{{ $project['download'] }}" target="_blank" rel="noopener noreferrer"
                        class="btn-primary px-5! py-2!">
                        <x-icon name="download" class="h-4 w-4" /> Download APK
                    </a>
                @endif
            </div>
        @endif
    </div>
</article>