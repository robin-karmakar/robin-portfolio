@props(['title', 'icon', 'items' => []])

<div class="card-soft p-5">
    <span class="text-gold-light">
        <x-icon :name="$icon" class="h-7 w-7" />
    </span>

    <h3 class="mt-4 text-[1rem] font-semibold text-fg">{{ $title }}</h3>

    <p class="mt-2 text-sm text-muted">{{ implode(', ', $items) }}</p>
</div>