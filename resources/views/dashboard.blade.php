<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard - SmartRepair</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    </head>
    <body>
        <!-- Navigation -->
        <nav class="nav-bar">
            <div class="nav-container">
                <a href="/" class="logo">
                    <span class="logo-accent">SMART</span><span class="logo-white">REPAIR</span>
                </a>
                <div class="nav-links">
                    <span class="user-name">Welcome, {{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary" style="padding: 0.75rem 1.5rem; font-size: 0.875rem;">SIGN OUT</button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- Dashboard Content -->
        <div class="dashboard-content" style="padding-top: 6rem;">
            <div class="container">
                <!-- Header -->
                <div class="dashboard-header" style="margin-bottom: 3rem;">
                    <h1 class="display-lg" style="margin-bottom: 0.5rem;">YOUR DASHBOARD</h1>
                    <p class="text-secondary">Manage your repair requests, bookings, and service history</p>
                </div>

                <!-- Stats Grid -->
                <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
                    <div class="stat-card" style="background-color: var(--color-dark-secondary); border: 1px solid var(--color-border-light); padding: 2rem; text-align: center;">
                        <div class="stat-number" style="font-size: 2.5rem; font-weight: var(--font-weight-bold); color: var(--color-accent); margin-bottom: 0.5rem;">0</div>
                        <div class="stat-label" style="font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary);">Active Requests</div>
                    </div>
                    <div class="stat-card" style="background-color: var(--color-dark-secondary); border: 1px solid var(--color-border-light); padding: 2rem; text-align: center;">
                        <div class="stat-number" style="font-size: 2.5rem; font-weight: var(--font-weight-bold); color: var(--color-accent); margin-bottom: 0.5rem;">0</div>
                        <div class="stat-label" style="font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary);">Completed Repairs</div>
                    </div>
                    <div class="stat-card" style="background-color: var(--color-dark-secondary); border: 1px solid var(--color-border-light); padding: 2rem; text-align: center;">
                        <div class="stat-number" style="font-size: 2.5rem; font-weight: var(--font-weight-bold); color: var(--color-accent); margin-bottom: 0.5rem;">0</div>
                        <div class="stat-label" style="font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary);">Total Spent</div>
                    </div>
                </div>

                <!-- Main Actions -->
                <div class="dashboard-actions" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
                    <!-- New Request Card -->
                    <div class="action-card card" style="padding: 2rem; display: flex; flex-direction: column; gap: 1.5rem;">
                        <div>
                            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem; text-transform: uppercase;">NEW REPAIR REQUEST</h3>
                            <p class="text-secondary">Start a new repair request and get instant quotes</p>
                        </div>
                        <a href="#" class="btn btn-primary" style="align-self: flex-start;">CREATE REQUEST</a>
                    </div>

                    <!-- Emergency Service Card -->
                    <div class="action-card card" style="padding: 2rem; display: flex; flex-direction: column; gap: 1.5rem; border: 1px solid rgba(255, 62, 0, 0.3);">
                        <div>
                            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem; text-transform: uppercase; color: var(--color-accent);">EMERGENCY SERVICE</h3>
                            <p class="text-secondary">Need immediate help? Call our 24/7 support</p>
                        </div>
                        <a href="{{ route('emergency') }}" class="btn btn-primary" style="align-self: flex-start;">GET EMERGENCY HELP</a>
                    </div>

                    <!-- Browse Services Card -->
                    <div class="action-card card" style="padding: 2rem; display: flex; flex-direction: column; gap: 1.5rem;">
                        <div>
                            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem; text-transform: uppercase;">BROWSE SERVICES</h3>
                            <p class="text-secondary">Explore all available repair services</p>
                        </div>
                        <a href="/#services" class="btn btn-secondary" style="align-self: flex-start;">VIEW SERVICES</a>
                    </div>
                </div>

                <!-- Content Section -->
                <div style="border-top: 1px solid var(--color-border-light); padding-top: 3rem;">
                    <!-- Active Requests Section -->
                    <div style="margin-bottom: 3rem;">
                        <h2 class="display-md" style="margin-bottom: 1.5rem;">ACTIVE REQUESTS</h2>
                        <div class="card" style="padding: 2rem; text-align: center;">
                            <p class="text-secondary" style="margin-bottom: 1.5rem;">You have no active repair requests yet.</p>
                            <a href="#" class="btn btn-primary">CREATE YOUR FIRST REQUEST</a>
                        </div>
                    </div>

                    <!-- Booking History Section -->
                    <div style="margin-bottom: 3rem;">
                        <h2 class="display-md" style="margin-bottom: 1.5rem;">BOOKING HISTORY</h2>
                        <div class="card" style="padding: 2rem; text-align: center;">
                            <p class="text-secondary" style="margin-bottom: 1.5rem;">Your completed repairs and bookings will appear here.</p>
                        </div>
                    </div>

                    <!-- Account Section -->
                    <div>
                        <h2 class="display-md" style="margin-bottom: 1.5rem;">ACCOUNT SETTINGS</h2>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                            <a href="{{ route('profile') }}" class="card" style="padding: 1.5rem; text-align: center; transition: all 0.2s ease;">
                                <div style="font-size: 1.5rem; margin-bottom: 1rem;">👤</div>
                                <h3 style="font-size: 0.875rem; text-transform: uppercase; margin-bottom: 0.5rem;">Profile</h3>
                                <p class="text-secondary" style="font-size: 0.75rem;">View and edit your profile</p>
                            </a>
                            <a href="#" class="card" style="padding: 1.5rem; text-align: center; transition: all 0.2s ease;">
                                <div style="font-size: 1.5rem; margin-bottom: 1rem;">🔐</div>
                                <h3 style="font-size: 0.875rem; text-transform: uppercase; margin-bottom: 0.5rem;">Security</h3>
                                <p class="text-secondary" style="font-size: 0.75rem;">Change password</p>
                            </a>
                            <a href="#" class="card" style="padding: 1.5rem; text-align: center; transition: all 0.2s ease;">
                                <div style="font-size: 1.5rem; margin-bottom: 1rem;">🔔</div>
                                <h3 style="font-size: 0.875rem; text-transform: uppercase; margin-bottom: 0.5rem;">Notifications</h3>
                                <p class="text-secondary" style="font-size: 0.75rem;">Manage alerts</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer style="margin-top: 4rem; padding: 2rem 1.5rem; text-align: center; border-top: 1px solid var(--color-border-light); background-color: var(--color-dark-secondary);">
            <p class="text-secondary" style="font-size: 0.75rem;">&copy; 2024 SmartRepair. All rights reserved.</p>
        </footer>
    </body>
</html>
