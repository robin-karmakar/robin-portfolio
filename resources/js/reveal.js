// Fades each section's content in when it scrolls into view,
// and fades it out again when it leaves, so the animation replays every time.
const blocks = document.querySelectorAll('main > section:not(#home) > .container-page');

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!('IntersectionObserver' in window) || reduceMotion) {
    // Fallback: show everything immediately
    blocks.forEach((block) => block.classList.add('is-visible'));
} else {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                // Add the class when visible, remove it when out of view
                entry.target.classList.toggle('is-visible', entry.isIntersecting);
            });
        },
        // Small threshold so tall sections (like Projects) start animating early
        { threshold: 0.05 }
    );

    blocks.forEach((block) => observer.observe(block));
}