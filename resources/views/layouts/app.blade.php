<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0B0B0B">

    <title>@yield('title', 'Robin Karmakar | Full Stack Developer')</title>
    <meta name="description"
        content="@yield('description', 'Portfolio of Robin Karmakar, a Full Stack Developer specializing in Flutter and Laravel.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">
    {{-- Marks that JavaScript is available, so the reveal animation can safely hide sections --}}
    <script>document.documentElement.classList.add('js');</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <a href="#main"
        class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[60] focus:rounded focus:bg-gold focus:px-4 focus:py-2 focus:text-base">
        Skip to content
    </a>

    <x-navbar />

    <main id="main">
        @yield('content')
    </main>

    <x-footer />
</body>

</html>