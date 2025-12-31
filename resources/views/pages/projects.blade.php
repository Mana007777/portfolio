@extends('layouts.app')

@section('content')
<h2 class="font-['Press_Start_2P'] text-lg text-fuchsia-400 mb-12">
    EXECUTABLES
</h2>

<div class="grid gap-8 md:grid-cols-2">

{{-- ======================
| API / BACKEND PROJECTS
====================== --}}
<div class="md:col-span-2">
    <p class="font-['Press_Start_2P'] text-xs text-zinc-500 mb-4">
        API / BACKEND SYSTEMS
    </p>
</div>

<div class="border border-zinc-800 p-6 hover:border-fuchsia-400
            shadow-[0_0_30px_rgba(232,121,249,0.15)]">
    <p class="font-['Press_Start_2P'] text-xs text-fuchsia-400 mb-3">
        TICKET_MANAGEMENT_SYSTEM
    </p>
    <p class="text-zinc-400 text-sm">
        API-driven system for efficient ticket creation, tracking,
        prioritization, and lifecycle management.
    </p>
</div>

<div class="border border-zinc-800 p-6 hover:border-fuchsia-400
            shadow-[0_0_30px_rgba(232,121,249,0.15)]">
    <p class="font-['Press_Start_2P'] text-xs text-fuchsia-400 mb-3">
        ONLINE_COURSE_PLATFORM
    </p>
    <p class="text-zinc-400 text-sm">
        Udemy-like REST API for course creation, enrollment,
        content delivery, and user management.
    </p>
</div>

<div class="border border-zinc-800 p-6 hover:border-fuchsia-400
            shadow-[0_0_30px_rgba(232,121,249,0.15)]">
    <p class="font-['Press_Start_2P'] text-xs text-fuchsia-400 mb-3">
        REALTIME_CHAT_API
    </p>
    <p class="text-zinc-400 text-sm">
        API-based chat system supporting real-time
        communication and message delivery.
    </p>
</div>

<div class="border border-zinc-800 p-6 hover:border-fuchsia-400
            shadow-[0_0_30px_rgba(232,121,249,0.15)]">
    <p class="font-['Press_Start_2P'] text-xs text-fuchsia-400 mb-3">
        POPCORN_MOVIE
    </p>
    <p class="text-zinc-400 text-sm">
        Movie discovery platform with external API integration,
        caching, and optimized database queries.
    </p>
</div>

{{-- ======================
| FULL STACK PROJECTS
====================== --}}
<div class="md:col-span-2 mt-10">
    <p class="font-['Press_Start_2P'] text-xs text-zinc-500 mb-4">
        FULL-STACK APPLICATIONS
    </p>
</div>

<div class="border border-zinc-800 p-6 hover:border-cyan-400
            shadow-[0_0_30px_rgba(34,211,238,0.15)]">
    <p class="font-['Press_Start_2P'] text-xs text-cyan-400 mb-3">
        SOCIAL_MEDIA_PLATFORM
    </p>
    <p class="text-zinc-400 text-sm">
        Full-stack social networking system with authentication,
        user interaction, and content sharing.
    </p>
</div>

<div class="border border-zinc-800 p-6 hover:border-cyan-400
            shadow-[0_0_30px_rgba(34,211,238,0.15)]">
    <p class="font-['Press_Start_2P'] text-xs text-cyan-400 mb-3">
        JOB_POSTING_WEBSITE
    </p>
    <p class="text-zinc-400 text-sm">
        Platform for job listings, applications,
        and employer-candidate management.
    </p>
</div>

<div class="border border-zinc-800 p-6 hover:border-cyan-400
            shadow-[0_0_30px_rgba(34,211,238,0.15)]">
    <p class="font-['Press_Start_2P'] text-xs text-cyan-400 mb-3">
        SECURE_BLOG
    </p>
    <p class="text-zinc-400 text-sm">
        Secure blogging system implementing authentication,
        authorization, and best security practices.
    </p>
</div>

<div class="border border-zinc-800 p-6 hover:border-cyan-400
            shadow-[0_0_30px_rgba(34,211,238,0.15)]">
    <p class="font-['Press_Start_2P'] text-xs text-cyan-400 mb-3">
        WEATHER_APPLICATION
    </p>
    <p class="text-zinc-400 text-sm">
        Dynamic weather application using backend APIs
        for real-time data retrieval.
    </p>
</div>

<div class="border border-zinc-800 p-6 hover:border-cyan-400
            shadow-[0_0_30px_rgba(34,211,238,0.15)]">
    <p class="font-['Press_Start_2P'] text-xs text-cyan-400 mb-3">
        VIDEO_GAME_RATING_SYSTEM
    </p>
    <p class="text-zinc-400 text-sm">
        Laravel-based platform for rating,
        reviewing, and managing video games.
    </p>
</div>

<div class="border border-zinc-800 p-6 hover:border-cyan-400
            shadow-[0_0_30px_rgba(34,211,238,0.15)]">
    <p class="font-['Press_Start_2P'] text-xs text-cyan-400 mb-3">
        PIXEL_POSITION_APP
    </p>
    <p class="text-zinc-400 text-sm">
        New-generation job posting system focused on
        modern UI and scalable backend architecture.
    </p>
</div>

{{-- ======================
| PERSONAL / ACADEMIC
====================== --}}
<div class="md:col-span-2 mt-10">
    <p class="font-['Press_Start_2P'] text-xs text-zinc-500 mb-4">
        PERSONAL & ACADEMIC PROJECTS
    </p>
</div>

<div class="border border-zinc-800 p-6 hover:border-emerald-400
            shadow-[0_0_30px_rgba(52,211,153,0.15)]">
    <p class="font-['Press_Start_2P'] text-xs text-emerald-400 mb-3">
        SNAKE_GAME
    </p>
    <p class="text-zinc-400 text-sm">
        Classic Snake game implemented in Python.
    </p>
</div>

<div class="border border-zinc-800 p-6 hover:border-emerald-400
            shadow-[0_0_30px_rgba(52,211,153,0.15)]">
    <p class="font-['Press_Start_2P'] text-xs text-emerald-400 mb-3">
        ORACLE_DATABASE_SYSTEM
    </p>
    <p class="text-zinc-400 text-sm">
        Complete database system project built using Oracle.
    </p>
</div>

<div class="border border-zinc-800 p-6 hover:border-emerald-400
            shadow-[0_0_30px_rgba(52,211,153,0.15)]">
    <p class="font-['Press_Start_2P'] text-xs text-emerald-400 mb-3">
        TELEGRAM_CONTENT_DOWNLOADER
    </p>
    <p class="text-zinc-400 text-sm">
        Python utility for downloading and managing Telegram media.
    </p>
</div>

<div class="border border-zinc-800 p-6 hover:border-emerald-400
            shadow-[0_0_30px_rgba(52,211,153,0.15)]">
    <p class="font-['Press_Start_2P'] text-xs text-emerald-400 mb-3">
        FIREFOX_TEST_EXTENSION
    </p>
    <p class="text-zinc-400 text-sm">
        Firefox extension for automated login
        and registration test cases.
    </p>
</div>

<div class="border border-zinc-800 p-6 hover:border-emerald-400
            shadow-[0_0_30px_rgba(52,211,153,0.15)]">
    <p class="font-['Press_Start_2P'] text-xs text-emerald-400 mb-3">
        AIRLINE_MANAGEMENT_SYSTEM
    </p>
    <p class="text-zinc-400 text-sm">
        Java desktop application for managing airline operations.
    </p>
</div>

<div class="border border-zinc-800 p-6 hover:border-emerald-400
            shadow-[0_0_30px_rgba(52,211,153,0.15)]">
    <p class="font-['Press_Start_2P'] text-xs text-emerald-400 mb-3">
        KEYLOGGER_TOOL
    </p>
    <p class="text-zinc-400 text-sm">
        Educational Python project for understanding
        system-level input capture.
    </p>
</div>

</div>
@endsection
