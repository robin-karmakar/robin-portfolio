<section id="skills" class="border-t border-gold/10 py-16 lg:py-24">
    <div class="container-page">
        <h2 class="section-title">Technical Skills</h2>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach (config('portfolio.skills') as $category)
                <x-skill-card :title="$category['title']" :icon="$category['icon']" :items="$category['items']" />
            @endforeach
        </div>
    </div>
</section>