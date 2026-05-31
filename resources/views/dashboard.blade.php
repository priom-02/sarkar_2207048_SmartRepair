<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SmartRepair</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @endif
</head>
<body>
    <nav class="border-b px-6 py-4" style="border-color: var(--color-border-light); background-color: var(--color-dark-secondary);">
        <div class="container flex items-center justify-between">
            <h1 class="font-bold uppercase" style="font-size: 1.5rem; letter-spacing: 0.1em;"><span class="text-accent">SMART</span>REPAIR</h1>
            <a href="/" class="text-secondary">← Back to Home</a>
        </div>
    </nav>
    
    <div class="container px-6" style="padding-top: 3rem; padding-bottom: 3rem;">
        <div class="card p-8" style="text-align: center;">
            <h2 class="display-lg mb-4">WELCOME TO YOUR DASHBOARD</h2>
            <p class="text-secondary mb-8">This is a placeholder dashboard. More features coming soon!</p>
            <a href="/" class="btn btn-primary btn-large">BACK HOME</a>
        </div>
    </div>
</body>
</html>
