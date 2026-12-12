// ---------- Mobile menu ----------
const toggle = document.getElementById("menu-toggle");
const menu = document.getElementById("mobile-menu");
const iconOpen = document.getElementById("icon-open");
const iconClose = document.getElementById("icon-close");

if (toggle && menu) {
    function setOpen(open) {
        menu.classList.toggle("hidden", !open);
        iconOpen.classList.toggle("hidden", open);
        iconClose.classList.toggle("hidden", !open);
        toggle.setAttribute("aria-expanded", String(open));
    }

    // Open or close when the hamburger button is clicked
    toggle.addEventListener("click", () => {
        setOpen(menu.classList.contains("hidden"));
    });

    // Close the menu after any menu link is clicked
    menu.querySelectorAll("a").forEach((link) => {
        link.addEventListener("click", () => setOpen(false));
    });

    // Close the menu when Escape is pressed
    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") setOpen(false);
    });

    // Close the menu when clicking outside of it
    document.addEventListener("click", (e) => {
        if (menu.classList.contains("hidden")) return;
        if (menu.contains(e.target) || toggle.contains(e.target)) return;
        setOpen(false);
    });

    // Close the menu when the screen becomes desktop-sized
    window.matchMedia("(min-width: 768px)").addEventListener("change", (e) => {
        if (e.matches) setOpen(false);
    });
}

// ---------- Scroll-spy: highlight the active nav link ----------
const navLinks = document.querySelectorAll("[data-nav-link]");
const sections = [...navLinks]
    .map((link) => document.querySelector(link.getAttribute("href")))
    .filter(Boolean);

if (sections.length && "IntersectionObserver" in window) {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const id = "#" + entry.target.id;
                navLinks.forEach((link) => {
                    link.classList.toggle(
                        "is-active",
                        link.getAttribute("href") === id,
                    );
                });
            });
        },
        { rootMargin: "-40% 0px -55% 0px" },
    );

    sections.forEach((section) => observer.observe(section));
}