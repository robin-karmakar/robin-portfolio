<section id="projects" class="border-t border-gold/10 py-16 lg:py-24">
    <div class="container-page">
        <h2 class="section-title">Featured Projects</h2>

        <p class="mt-4 max-w-xl text-fg/80">
            A selection of projects I've built with Flutter and Laravel.
        </p>

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach (config('portfolio.projects') as $project)
                <x-project-card :project="$project" />
            @endforeach
        </div>
    </div>
</section>