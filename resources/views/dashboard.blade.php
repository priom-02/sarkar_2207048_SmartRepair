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
                        <a href="{{ route('service-requests.create') }}" class="btn btn-primary" style="align-self: flex-start;">CREATE REQUEST</a>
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
                    <!-- Technician Proposals Section -->
                    <div style="margin-bottom: 3rem;">
                        <h2 class="display-md" style="margin-bottom: 1.5rem;">TECHNICIAN PROPOSALS</h2>
                        @forelse ($pendingProposals as $proposal)
                            <div class="card" style="padding: 2rem; margin-bottom: 1.5rem;">
                                <!-- Header with Service Type and Status -->
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1.5rem; gap: 1rem; flex-wrap: wrap;">
                                    <div>
                                        <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">
                                            @switch($proposal->service_type)
                                                @case('plumbing')
                                                    🔧 Plumbing Request
                                                    @break
                                                @case('electrical')
                                                    ⚡ Electrical Request
                                                    @break
                                                @case('appliance')
                                                    🏠 Appliance Repair Request
                                                    @break
                                                @case('hvac')
                                                    ❄️ HVAC Request
                                                    @break
                                                @case('home-maintenance')
                                                    🏡 Home Maintenance Request
                                                    @break
                                                @case('locksmith')
                                                    🔐 Locksmith Request
                                                    @break
                                            @endswitch
                                        </h3>
                                        <p class="text-secondary" style="font-size: 0.875rem;">📍 {{ $proposal->location }}</p>
                                    </div>
                                    <div style="background-color: rgba(255, 62, 0, 0.1); padding: 0.75rem 1rem; border: 1px solid var(--color-accent); border-radius: 4px;">
                                        <p style="font-size: 0.75rem; text-transform: uppercase; color: var(--color-text-secondary); margin-bottom: 0.25rem;">Status</p>
                                        <p style="color: var(--color-accent); font-weight: var(--font-weight-bold);">⏳ AWAITING RESPONSE</p>
                                    </div>
                                </div>

                                <!-- Technician Profile Section -->
                                <div style="background-color: var(--color-dark-secondary); border: 1px solid var(--color-border-light); padding: 1.5rem; margin-bottom: 1.5rem; border-radius: 4px;">
                                    <p style="font-size: 0.875rem; text-transform: uppercase; color: var(--color-accent); margin-bottom: 1rem;">Proposed By</p>
                                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                                        <div style="width: 80px; height: 80px; background-color: var(--color-dark-tertiary); border: 2px solid var(--color-accent); display: flex; align-items: center; justify-content: center; font-size: 2rem; border-radius: 4px;">
                                            @if ($proposal->technician->profile_picture)
                                                <img src="{{ asset('storage/profile-pictures/' . basename($proposal->technician->profile_picture)) }}" alt="Technician" style="width: 100%; height: 100%; object-fit: cover; border-radius: 2px;">
                                            @else
                                                👤
                                            @endif
                                        </div>
                                        <div>
                                            <h4 style="font-size: 1.125rem; margin-bottom: 0.25rem;">{{ $proposal->technician->name }}</h4>
                                            <p class="text-secondary" style="font-size: 0.875rem; margin-bottom: 0.5rem;">📞 {{ $proposal->technician->phone }}</p>
                                            @if ($proposal->technician->hourly_rate)
                                                <p style="font-size: 0.875rem; color: var(--color-accent); font-weight: var(--font-weight-bold);">${{ $proposal->technician->hourly_rate }}/hour</p>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Technician Stats -->
                                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; border-top: 1px solid var(--color-border-light); padding-top: 1rem;">
                                        <div>
                                            <p class="text-secondary" style="font-size: 0.75rem; text-transform: uppercase; margin-bottom: 0.25rem;">Experience</p>
                                            <p style="font-weight: var(--font-weight-bold);">{{ $proposal->technician->years_of_experience }} years</p>
                                        </div>
                                        <div>
                                            <p class="text-secondary" style="font-size: 0.75rem; text-transform: uppercase; margin-bottom: 0.25rem;">Skills</p>
                                            <p style="font-weight: var(--font-weight-bold); font-size: 0.875rem;">{{ implode(', ', $proposal->technician->skills ?? []) }}</p>
                                        </div>
                                        <div>
                                            <p class="text-secondary" style="font-size: 0.75rem; text-transform: uppercase; margin-bottom: 0.25rem;">Avg Rating</p>
                                            <p style="font-weight: var(--font-weight-bold);">
                                                @php $rating = $proposal->technician->averageRating(); @endphp
                                                @if ($rating)
                                                    ⭐ {{ number_format($rating, 1) }}
                                                @else
                                                    <span class="text-secondary">No ratings yet</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Rate Comparison -->
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                                    <div style="background-color: rgba(255, 255, 255, 0.02); border: 1px solid var(--color-border-light); padding: 1rem; text-align: center;">
                                        <p class="text-secondary" style="font-size: 0.875rem; margin-bottom: 0.5rem;">Original Rate</p>
                                        <p style="font-size: 1.5rem; font-weight: var(--font-weight-bold);">${{ number_format($proposal->cost, 2) }}</p>
                                    </div>
                                    <div style="background-color: rgba(255, 62, 0, 0.05); border: 1px solid var(--color-accent); padding: 1rem; text-align: center;">
                                        <p style="font-size: 0.875rem; margin-bottom: 0.5rem; color: var(--color-accent); font-weight: var(--font-weight-bold); text-transform: uppercase;">Proposed Rate</p>
                                        <p style="font-size: 1.5rem; font-weight: var(--font-weight-bold); color: var(--color-accent);">${{ number_format($proposal->proposed_rate, 2) }}</p>
                                        @if ($proposal->proposed_rate > $proposal->cost)
                                            <p style="font-size: 0.75rem; color: var(--color-accent); margin-top: 0.25rem;">+${{ number_format($proposal->proposed_rate - $proposal->cost, 2) }}</p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Request Details -->
                                <div style="background-color: rgba(255, 255, 255, 0.02); padding: 1rem; border-left: 2px solid var(--color-accent); margin-bottom: 1.5rem;">
                                    <p class="text-secondary" style="font-size: 0.875rem; margin-bottom: 0.5rem;"><strong>Scheduled:</strong> {{ $proposal->scheduled_at->format('M d, Y \a\t g:i A') }}</p>
                                    <p class="text-secondary" style="font-size: 0.875rem;"><strong>Issue:</strong> {{ Str::limit($proposal->description, 100) }}</p>
                                </div>

                                <!-- Action Buttons -->
                                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                                    <form action="{{ route('customer.accept-proposal', $proposal) }}" method="POST" style="flex: 1; min-width: 150px;">
                                        @csrf
                                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.875rem;">✓ ACCEPT PROPOSAL</button>
                                    </form>
                                    <form action="{{ route('customer.reject-proposal', $proposal) }}" method="POST" style="flex: 1; min-width: 150px;">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary" style="width: 100%; padding: 0.875rem;">✗ REJECT PROPOSAL</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="card" style="padding: 2rem; text-align: center;">
                                <p class="text-secondary" style="margin-bottom: 1.5rem;">No pending technician proposals.</p>
                            </div>
                        @endforelse
                    </div>
                    <div style="margin-bottom: 3rem;">
                        <h2 class="display-md" style="margin-bottom: 1.5rem;">ACTIVE REQUESTS</h2>
                        @forelse ($activeRequests as $request)
                            <div class="card" style="padding: 2rem; margin-bottom: 1.5rem;">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem; gap: 1rem; flex-wrap: wrap;">
                                    <div>
                                        <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">
                                            @switch($request->service_type)
                                                @case('plumbing')
                                                    🔧 Plumbing
                                                    @break
                                                @case('electrical')
                                                    ⚡ Electrical
                                                    @break
                                                @case('appliance')
                                                    🏠 Appliance Repair
                                                    @break
                                                @case('hvac')
                                                    ❄️ HVAC
                                                    @break
                                                @case('home-maintenance')
                                                    🏡 Home Maintenance
                                                    @break
                                                @case('locksmith')
                                                    🔐 Locksmith
                                                    @break
                                            @endswitch
                                        </h3>
                                        <p class="text-secondary">📍 {{ $request->location }}</p>
                                    </div>
                                    <div style="text-align: right;">
                                        <p style="font-size: 0.875rem; color: var(--color-accent); text-transform: uppercase; font-weight: var(--font-weight-bold);">IN PROGRESS</p>
                                        <p style="font-size: 1.5rem; font-weight: var(--font-weight-bold);">${{ number_format($request->cost, 2) }}</p>
                                    </div>
                                </div>
                                <p class="text-secondary" style="font-size: 0.875rem; margin-bottom: 1rem;">📞 Technician: {{ $request->technician->name ?? 'Assigned' }}</p>
                                <p class="text-secondary">{{ Str::limit($request->description, 150) }}</p>
                            </div>
                        @empty
                            <div class="card" style="padding: 2rem; text-align: center;">
                                <p class="text-secondary" style="margin-bottom: 1.5rem;">You have no active repair requests yet.</p>
                                <a href="{{ route('service-requests.create') }}" class="btn btn-primary">CREATE YOUR FIRST REQUEST</a>
                            </div>
                        @endforelse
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
