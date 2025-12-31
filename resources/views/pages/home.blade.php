@extends('layouts.app')

@section('content')
<div class="grid gap-16 md:grid-cols-2 items-center">

    <!-- LEFT -->
    <div>
        <h1 class="font-['Press_Start_2P'] text-3xl leading-relaxed text-cyan-400">
            LARAVEL<br>
            DEVELOPER
        </h1>

        <p class="mt-8 text-zinc-400 leading-relaxed max-w-md">
            I design and build secure, scalable backend systems
            with Laravel, focusing on architecture,
            performance, and long-term maintainability.
        </p>

        <div class="mt-10 flex gap-4">
            <a href="/projects"
               class="px-6 py-3 text-xs uppercase tracking-widest
                      border border-cyan-400 text-cyan-400
                      hover:bg-cyan-400 hover:text-black
                      shadow-[0_0_30px_rgba(34,211,238,0.35)]">
                View Projects
            </a>

            <a href="/about"
               class="px-6 py-3 text-xs uppercase tracking-widest
                      border border-zinc-700 text-zinc-300
                      hover:border-zinc-400 hover:text-white">
                CV
            </a>
        </div>
    </div>

    <!-- RIGHT: CYBERPUNK PIXEL FRAME -->
    <div class="relative h-96 border border-zinc-800 overflow-hidden">

        <!-- GRID BACKGROUND -->
        <div class="absolute inset-0
            bg-[linear-gradient(rgba(255,255,255,0.04)_1px,transparent_1px),
                linear-gradient(90deg,rgba(255,255,255,0.04)_1px,transparent_1px)]
            bg-[size:24px_24px]">
        </div>

        <!-- GLOW FRAME -->
        <div class="absolute inset-4 border border-cyan-400
                    shadow-[0_0_40px_rgba(34,211,238,0.35)]">
        </div>

        <!-- PIXEL PORTRAIT -->
        <img
            src="/images/pixel.png"
            alt="Pixel portrait of Abdullah"
            class="absolute inset-6 w-[calc(100%-3rem)] h-[calc(100%-3rem)]
                   object-cover pixelated"
        />

        <!-- STATUS TAG -->
        <div class="absolute bottom-4 left-4
                    font-['Press_Start_2P'] text-xs text-fuchsia-400
                    bg-black/70 px-3 py-1 border border-fuchsia-400
                    shadow-[0_0_20px_rgba(232,121,249,0.6)]">
            ONLINE
        </div>

        <!-- CORNER DECOR -->
        <div class="absolute top-2 right-2 text-fuchsia-400 text-xs font-['Press_Start_2P']">
            ID: ADB-01
        </div>
    </div>

</div>
@endsection
