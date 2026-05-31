<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SmartRepair - Local Service Platform</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        @endif
    </head>
    <body>
        <!-- Navigation -->
        <nav class="flex items-center justify-between px-6 py-4">
            <div class="logo">
                <span class="text-accent">SMART</span>REPAIR
            </div>
            <div class="flex items-center gap-6">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-secondary">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-secondary" style="transition: color 0.2s; cursor: pointer;">
                        LOG IN
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            REGISTER
                        </a>
                    @endif
                @endauth
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="pt-32 pb-20 px-6">
            <div class="container flex flex-col lg:grid-cols-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 5rem; align-items: center;">
                <div>
                    <h1 class="display-xl mb-6">
                        EXPERT REPAIRS<br><span class="text-accent">AT YOUR DOOR</span>
                    </h1>
                    <p class="mb-8" style="font-size: 1.125rem; color: var(--color-text-secondary);">
                        Connect with verified local technicians. Get instant quotes, real-time tracking, and trusted service in minutes.
                    </p>
                    <div class="flex gap-4 flex-wrap">
                        <button class="btn btn-primary btn-large">
                            BOOK NOW
                        </button>
                        <button class="btn btn-secondary btn-large">
                            EMERGENCY SERVICE
                        </button>
                    </div>
                </div>
                <div class="card p-8" style="min-height: 24rem; display: flex; align-items: center; justify-content: center;">
                    <div style="text-align: center; color: var(--color-text-secondary);">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">⚙️</div>
                        <p class="uppercase font-semibold tracking-wider">Ready to Fix Anything</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Emergency Alert Banner -->
        <section class="emergency px-6 py-8">
            <div class="container flex items-center justify-between gap-8" style="flex-wrap: wrap;">
                <div>
                    <h3 class="display-md mb-2">🚨 EMERGENCY REPAIRS</h3>
                    <p class="text-secondary">Water damage • Electrical issues • Gas leaks</p>
                </div>
                <button class="btn btn-primary btn-large">
                    CALL NOW
                </button>
            </div>
        </section>

        <!-- Service Categories Section -->
        <section class="py-20 px-6">
            <div class="container">
                <h2 class="display-lg mb-12">SERVICES</h2>
                <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem;">
                    @php
                        $services = [
                            ['title' => 'PLUMBING', 'icon' => '🚰', 'description' => 'Leaks, repairs, installations'],
                            ['title' => 'ELECTRICAL', 'icon' => '⚡', 'description' => 'Wiring, circuits, emergencies'],
                            ['title' => 'CARPENTRY', 'icon' => '🔨', 'description' => 'Repairs, installations, modifications'],
                            ['title' => 'AC & HEATING', 'icon' => '❄️', 'description' => 'Maintenance, repairs, installation'],
                            ['title' => 'APPLIANCES', 'icon' => '🍳', 'description' => 'Kitchen & laundry repairs'],
                            ['title' => 'PAINTING', 'icon' => '🎨', 'description' => 'Interior & exterior services'],
                        ];
                    @endphp
                    @foreach ($services as $service)
                        <div class="card p-6" style="cursor: pointer; transition: border-color 0.2s; display: flex; flex-direction: column;">
                            <div style="font-size: 2rem; margin-bottom: 1rem;">{{ $service['icon'] }}</div>
                            <h3 class="uppercase font-bold mb-2" style="color: var(--color-text-primary); font-size: 1.25rem;">
                                {{ $service['title'] }}
                            </h3>
                            <p class="text-secondary" style="font-size: 0.875rem;">{{ $service['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section class="py-20 px-6">
            <div class="container">
                <h2 class="display-lg mb-12">HOW IT WORKS</h2>
                <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                    @php
                        $steps = [
                            ['num' => '01', 'title' => 'DESCRIBE', 'desc' => 'Tell us what needs fixing'],
                            ['num' => '02', 'title' => 'GET QUOTE', 'desc' => 'Instant price estimate'],
                            ['num' => '03', 'title' => 'BOOK SERVICE', 'desc' => 'Choose your technician'],
                            ['num' => '04', 'title' => 'TRACK & RECEIVE', 'desc' => 'Real-time location tracking'],
                        ];
                    @endphp
                    @foreach ($steps as $step)
                        <div class="card p-6" style="text-align: center; display: flex; flex-direction: column; justify-content: center;">
                            <div style="font-size: 3rem; font-weight: bold; color: var(--color-accent); margin-bottom: 1rem;">{{ $step['num'] }}</div>
                            <h3 class="uppercase font-bold mb-2" style="font-size: 1.125rem;">{{ $step['title'] }}</h3>
                            <p class="text-secondary" style="font-size: 0.875rem;">{{ $step['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-24 px-6 dark-secondary">
            <div class="container" style="text-align: center; max-width: 50rem;">
                <h2 class="display-lg mb-6">
                    READY TO GET STARTED?
                </h2>
                <p class="text-secondary mb-12" style="font-size: 1.125rem;">
                    Join thousands of satisfied customers getting expert repairs in minutes.
                </p>
                <button class="btn btn-primary btn-large">
                    BOOK YOUR REPAIR TODAY
                </button>
            </div>
        </section>

        <!-- Footer -->
        <footer class="px-6 py-12">
            <div class="container">
                <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
                    <div>
                        <h4 class="display-md mb-4">SmartRepair</h4>
                        <p class="text-secondary" style="font-size: 0.875rem;">Professional local repair services at your doorstep.</p>
                    </div>
                    <div>
                        <h4 class="font-bold uppercase text-sm mb-4">SERVICES</h4>
                        <ul style="list-style: none; padding: 0;">
                            <li style="margin-bottom: 0.5rem;"><a href="#" class="text-secondary" style="font-size: 0.875rem;">Plumbing</a></li>
                            <li style="margin-bottom: 0.5rem;"><a href="#" class="text-secondary" style="font-size: 0.875rem;">Electrical</a></li>
                            <li style="margin-bottom: 0.5rem;"><a href="#" class="text-secondary" style="font-size: 0.875rem;">Carpentry</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold uppercase text-sm mb-4">COMPANY</h4>
                        <ul style="list-style: none; padding: 0;">
                            <li style="margin-bottom: 0.5rem;"><a href="#" class="text-secondary" style="font-size: 0.875rem;">About</a></li>
                            <li style="margin-bottom: 0.5rem;"><a href="#" class="text-secondary" style="font-size: 0.875rem;">Careers</a></li>
                            <li style="margin-bottom: 0.5rem;"><a href="#" class="text-secondary" style="font-size: 0.875rem;">Contact</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold uppercase text-sm mb-4">LEGAL</h4>
                        <ul style="list-style: none; padding: 0;">
                            <li style="margin-bottom: 0.5rem;"><a href="#" class="text-secondary" style="font-size: 0.875rem;">Privacy</a></li>
                            <li style="margin-bottom: 0.5rem;"><a href="#" class="text-secondary" style="font-size: 0.875rem;">Terms</a></li>
                            <li style="margin-bottom: 0.5rem;"><a href="#" class="text-secondary" style="font-size: 0.875rem;">Support</a></li>
                        </ul>
                    </div>
                </div>
                <div class="border-t" style="padding-top: 2rem; text-align: center; color: var(--color-text-secondary); font-size: 0.875rem;">
                    <p>&copy; 2026 SmartRepair. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </body>
</html>
