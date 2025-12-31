@extends('layouts.app')

@section('content')

@php
$sections = [

/* =======================
|  LARAVEL CORE & LIFECYCLE
======================= */
[
    'title' => 'LARAVEL CORE & LIFECYCLE',
    'color' => 'fuchsia',
    'intro' => 'I deeply understand Laravel’s internal architecture, application lifecycle, and how framework internals coordinate at runtime.',
    'items' => [
        'Application bootstrapping from public/index.php',
        'Framework initialization via bootstrap/app.php',
        'Environment loading and precedence (.env, server vars)',
        'Configuration repository and config caching internals',
        'HTTP Kernel vs Console Kernel responsibilities',
        'Middleware pipeline execution order',
        'Request → Response lifecycle flow',
        'Service provider registration, priority, and boot order',
        'Deferred providers and lazy service loading',
        'Dependency resolution via the IoC container',
        'Contextual bindings and scoped lifetimes',
    ],
    'outro' => 'I understand how Laravel boots, resolves dependencies, and processes every request end-to-end.'
],

/* =======================
|  ROUTING & HTTP LAYER
======================= */
[
    'title' => 'ROUTING & HTTP LAYER',
    'color' => 'cyan',
    'intro' => 'I design routing layers with security, performance, and maintainability in mind.',
    'items' => [
        'HTTP verbs and REST semantics',
        'Route parameters and optional parameters',
        'Route constraints and regex validation',
        'Named routes and URL generation',
        'Route groups, prefixes, and namespaces',
        'Middleware assignment and stacking',
        'Implicit and explicit route model binding',
        'Custom route key resolution',
        'Signed and temporary signed routes',
        'Fallback routes and graceful degradation',
        'Route caching and invalidation strategies',
    ],
    'outro' => 'Routing is a contract — not a dumping ground for logic.'
],

/* =======================
|  CONTROLLERS & REQUESTS
======================= */
[
    'title' => 'CONTROLLERS & REQUEST HANDLING',
    'color' => 'emerald',
    'intro' => 'I keep controllers thin and intentional, acting only as orchestration layers.',
    'items' => [
        'Single-action and invokable controllers',
        'Separation of concerns between controllers and services',
        'Form Request validation lifecycle',
        'Authorization via requests and policies',
        'Constructor vs method dependency injection',
        'Avoiding fat controllers and hidden logic',
        'DTO-style request data handling',
    ],
    'outro' => 'Controllers coordinate work — they do not perform it.'
],

/* =======================
|  AUTHENTICATION SYSTEM
======================= */
[
    'title' => 'AUTHENTICATION SYSTEM',
    'color' => 'cyan',
    'intro' => 'I understand Laravel authentication internals beyond basic login and logout.',
    'items' => [
        'Guards and authentication drivers',
        'User providers and credential resolution',
        'Session-based authentication lifecycle',
        'Remember-me token mechanics',
        'Cookie encryption and signing',
        'Login, registration, and logout flows',
        'Email verification internals',
        'Password reset tokens and throttling',
        'Stateful vs stateless authentication',
        'Multi-guard and multi-auth architectures',
    ],
    'outro' => 'Auth is about trust boundaries, not forms.'
],

/* =======================
|  AUTHORIZATION
======================= */
[
    'title' => 'AUTHORIZATION & ACCESS CONTROL',
    'color' => 'fuchsia',
    'intro' => 'I enforce authorization at the correct architectural layers.',
    'items' => [
        'Gates vs Policies and trade-offs',
        'Policy auto-discovery',
        'Controller and route authorization helpers',
        'Model-based authorization',
        'Role-based and permission-based systems',
        'Authorization via middleware',
        'Avoiding authorization leaks',
    ],
    'outro' => 'Authorization must be explicit, testable, and auditable.'
],

/* =======================
|  ELOQUENT ORM
======================= */
[
    'title' => 'ELOQUENT ORM & DATA ACCESS',
    'color' => 'cyan',
    'intro' => 'I use Eloquent intentionally, aware of both its strengths and pitfalls.',
    'items' => [
        'All relationship types including polymorphic relations',
        'Lazy, eager, and lazy eager loading',
        'Preventing lazy loading in production',
        'Solving the N+1 query problem',
        'Query optimization and inspection',
        'Accessors, mutators, and custom casts',
        'Mass assignment protection',
        'Attribute objects and value casting',
    ],
    'outro' => 'ORM convenience must never hide performance costs.'
],

/* =======================
|  DATABASE & CONCURRENCY
======================= */
[
    'title' => 'DATABASE & CONCURRENCY',
    'color' => 'emerald',
    'intro' => 'I design databases with scalability and data safety in mind.',
    'items' => [
        'Migrations and schema evolution',
        'Foreign keys and referential integrity',
        'Indexes and composite indexing strategies',
        'When indexes help vs hurt performance',
        'Database transactions and rollback safety',
        'Row-level locks and isolation levels',
        'Preventing race conditions',
    ],
    'outro' => 'Data integrity is non-negotiable.'
],

/* =======================
|  EVENTS, OBSERVERS & PIPELINES
======================= */
[
    'title' => 'EVENTS, OBSERVERS & PIPELINES',
    'color' => 'fuchsia',
    'intro' => 'I use Laravel’s event-driven architecture with discipline.',
    'items' => [
        'Events and listeners for decoupled workflows',
        'Synchronous vs queued listeners',
        'Model observers and lifecycle hooks',
        'Observer pitfalls and hidden side effects',
        'Observers combined with transactions',
        'Pipeline pattern for request and data processing',
    ],
    'outro' => 'Decoupling is powerful — misuse is dangerous.'
],

/* =======================
|  QUEUES, HORIZON & SCHEDULER
======================= */
[
    'title' => 'QUEUES, HORIZON & SCHEDULER',
    'color' => 'cyan',
    'intro' => 'I build reliable background processing systems.',
    'items' => [
        'Queue jobs and dispatch strategies',
        'Retry policies and failure handling',
        'Idempotent job design',
        'Preventing overlapping jobs',
        'Laravel Horizon monitoring and tuning',
        'Scheduler configuration and cron integration',
        'Choosing scheduler vs queues',
    ],
    'outro' => 'Background work must be observable and fault-tolerant.'
],

/* =======================
|  LIVEWIRE & FRONTEND STATE
======================= */
[
    'title' => 'LIVEWIRE & FRONTEND STATE',
    'color' => 'emerald',
    'intro' => 'I use Livewire for reactive UIs while respecting backend boundaries.',
    'items' => [
        'Livewire component lifecycle',
        'State hydration and dehydration',
        'Wire:model and entanglement',
        'Validation and authorization inside components',
        'Avoiding business logic in Livewire',
        'Performance and DOM diffing awareness',
    ],
    'outro' => 'Livewire is a bridge — not a backend replacement.'
],

/* =======================
|  CACHING, FILESYSTEMS & PERFORMANCE
======================= */
[
    'title' => 'CACHING & PERFORMANCE',
    'color' => 'cyan',
    'intro' => 'I optimize applications using Laravel’s caching and filesystem tools.',
    'items' => [
        'Cache drivers and store selection',
        'Cache tagging and invalidation',
        'Query and response caching',
        'Filesystem abstraction and disk drivers',
        'Signed URLs for file access',
        'Performance trade-offs and bottlenecks',
    ],
    'outro' => 'Caching is a strategy, not a band-aid.'
],

/* =======================
|  TESTING & QUALITY
======================= */
[
    'title' => 'TESTING & QUALITY',
    'color' => 'fuchsia',
    'intro' => 'I treat testing as part of architecture, not an afterthought.',
    'items' => [
        'Pest testing philosophy',
        'Feature vs unit tests',
        'HTTP and Livewire testing',
        'Database isolation strategies',
        'Mocking and faking services',
        'Avoiding brittle tests',
    ],
    'outro' => 'Untested code is untrusted code.'
],

/* =======================
|  SECURITY & HARDENING
======================= */
[
    'title' => 'SECURITY & HARDENING',
    'color' => 'emerald',
    'intro' => 'I focus on real-world security threats.',
    'items' => [
        'CSRF protection mechanisms',
        'Password hashing and timing attacks',
        'Session fixation and hijacking prevention',
        'Mass assignment and data exposure',
        'Validation as a security layer',
        'Secure file uploads',
    ],
    'outro' => 'Security is about mindset, not checklists.'
],

/* =======================
|  DEV PHILOSOPHY
======================= */
[
    'title' => 'DEVELOPMENT PHILOSOPHY',
    'color' => 'fuchsia',
    'intro' => 'My philosophy drives every architectural decision.',
    'items' => [
        'Readable and predictable code',
        'Explicit over implicit behavior',
        'Security-first design',
        'Maintainable structures',
        'Avoiding premature abstraction',
        'Clarity over cleverness',
    ],
    'outro' => 'Correctness always comes before speed.'
],

];
@endphp

@foreach ($sections as $section)
<div class="mb-20">

    <h2 class="font-['Press_Start_2P']
               text-2xl md:text-3xl
               text-{{ $section['color'] }}-400
               mb-6 tracking-widest">
        {{ $section['title'] }}
    </h2>

    <div class="max-w-4xl border border-zinc-800 p-8
                shadow-[0_0_40px_rgba(255,255,255,0.08)]">

        <p class="text-zinc-300 leading-relaxed">
            {{ $section['intro'] }}
        </p>

        <ul class="mt-6 space-y-2 text-zinc-400 text-sm">
            @foreach ($section['items'] as $item)
                <li>▸ {{ $item }}</li>
            @endforeach
        </ul>

        <p class="mt-6 text-zinc-400 leading-relaxed">
            {{ $section['outro'] }}
        </p>

    </div>

</div>
@endforeach

@endsection
