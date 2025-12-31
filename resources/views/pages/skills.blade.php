@extends('layouts.app')

@section('content')
<h2 class="font-['Press_Start_2P'] text-lg text-cyan-400 mb-12">
    MODULES
</h2>

<div class="grid gap-8 md:grid-cols-3">

@foreach ([
    'Programming Languages' => [
        'PHP ',
        'Java ',
        'Python ',
        'SQL ',
        'C++',
    ],

    'Backend & Web' => [
        'Laravel (Advanced)',
        'REST API Design',
        'Authentication & Authorization',
        'MVC & Clean Architecture',
        'Server-side Validation',
        'Session & Cookie Handling',
    ],

    'Databases' => [
        'MySQL',
        'PostgreSQL',
        'SQLite',
        'Indexes & Composite Indexes',
        'Transactions & Rollbacks',
        'Concurrency & Locks',
    ],

    'Frontend & UI' => [
        'HTML5',
        'CSS3',
        'Tailwind CSS',
        'Blade Templates',
        'Responsive Design',
        'Basic JavaScript DOM Handling',
    ],

    'Operating Systems' => [
        'Windows (Primary)',
        'Linux (Ubuntu, Kali)',
        'Oracle Linux',
        'WSL2 Environment',
        
    ],

    'DevOps & Environment' => [
        'Docker & Docker Compose',
        'Laravel Sail',
        'Environment Variables',
        'CLI-Based Development',
        'Process Management',
    ],

    'Tools & Workflow' => [
        'Git & GitHub',
        'Linux CLI',
        'VS Code',
        'Postman',
        'VirtualBox',
    ],

    'Testing & Debugging' => [
        'Pest Testing',
        'PHPUnit Basics',
        'Manual API Testing',
        'Query Debugging',
        'Log Analysis',
    ],

    'Security Awareness' => [
        'Input Validation',
        'Password Hashing',
        'CSRF Protection',
        'Session Security',
        'Basic Network Security Concepts',
    ],

] as $title => $items)

<div class="border border-zinc-800 p-6 hover:border-cyan-400 transition">
    <p class="font-['Press_Start_2P'] text-xs text-cyan-400 mb-4">
        {{ strtoupper($title) }}
    </p>

    <ul class="space-y-2 text-sm text-zinc-400">
        @foreach ($items as $item)
            <li>▸ {{ $item }}</li>
        @endforeach
    </ul>
</div>

@endforeach

</div>
@endsection
