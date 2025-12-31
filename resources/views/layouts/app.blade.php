<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Abdullah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Pixel + Clean fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=press-start-2p:400|inter:400,500,600" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-zinc-950 text-zinc-100 font-['Inter']">

<!-- HUD FRAME -->
<div class="min-h-screen">

<!-- TOP HUD -->
<header class="sticky top-0 z-50 border-b border-zinc-800 bg-zinc-950/80 backdrop-blur">
    <div class="mx-auto max-w-6xl px-6 h-16 flex items-center justify-between">
        <span class="font-['Press_Start_2P'] text-xs text-cyan-400 tracking-widest">
            ABDULLAH
        </span>

        <nav class="flex gap-6 text-xs uppercase tracking-widest text-zinc-400">
            <a href="/" class="hover:text-cyan-400">Home</a>
            <a href="/about" class="hover:text-cyan-400">Laravel</a>
            <a href="/skills" class="hover:text-cyan-400">Extra skill</a>
            <a href="/projects" class="hover:text-cyan-400">Projects</a>
        </nav>
    </div>
</header>

<!-- PAGE -->
<main class="mx-auto max-w-6xl px-6 py-20">
    @yield('content')
</main>

<!-- FOOTER -->
<footer class="border-t border-zinc-800 py-6 text-center text-xs text-zinc-500">
    © {{ now()->year }} Abdullah
</footer>

</div>
</body>
</html>
