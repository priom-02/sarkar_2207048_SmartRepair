<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Technician Dashboard - SmartRepair</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <style>
            .skill-badge {
                display: inline-block;
                background-color: rgba(255, 62, 0, 0.1);
                border: 1px solid var(--color-accent);
                color: var(--color-accent);
                padding: 0.5rem 1rem;
                border-radius: 4px;
                font-size: 0.875rem;
                text-transform: uppercase;
                margin-right: 0.5rem;
                margin-bottom: 0.5rem;
            }

            .request-card {
                background-color: var(--color-dark-secondary);
                border: 1px solid var(--color-border-light);
                padding: 1.5rem;
                margin-bottom: 1.5rem;
                transition: all 0.2s ease;
            }

            .request-card:hover {
                border-color: var(--color-accent);
                background-color: rgba(255, 62, 0, 0.02);
            }

            .request-header {
                display: flex;
                justify-content: space-between;
                align-items: start;
                margin-bottom: 1rem;
                gap: 1rem;
                flex-wrap: wrap;
            }

            .service-type {
                color: var(--color-accent);
                font-weight: var(--font-weight-bold);
                text-transform: uppercase;
                font-size: 1.125rem;
            }

            .request-location {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                color: var(--color-text-secondary);
                font-size: 0.875rem;
                margin-bottom: 0.75rem;
            }

            .request-description {
                background-color: rgba(255, 255, 255, 0.02);
                padding: 1rem;
                border-left: 2px solid var(--color-accent);
                margin: 1rem 0;
                font-size: 0.95rem;
                line-height: 1.6;
            }

            .request-meta {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
                gap: 1rem;
                margin: 1rem 0;
                padding: 1rem 0;
                border-top: 1px solid var(--color-border-light);
                border-bottom: 1px solid var(--color-border-light);
            }

            .meta-item {
                display: flex;
                flex-direction: column;
                gap: 0.25rem;
            }

            .meta-label {
                font-size: 0.75rem;
                text-transform: uppercase;
                color: var(--color-text-secondary);
                letter-spacing: 0.05em;
            }

            .meta-value {
                font-weight: var(--font-weight-bold);
                color: var(--color-text-primary);
                font-size: 1rem;
            }

            .request-actions {
                display: flex;
                gap: 1rem;
                margin-top: 1.5rem;
                flex-wrap: wrap;
            }

            .stat-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 1.5rem;
                margin-bottom: 3rem;
            }

            .stat-card {
                background-color: var(--color-dark-secondary);
                border: 1px solid var(--color-border-light);
                padding: 1.5rem;
                text-align: center;
            }

            .stat-number {
                font-size: 2.5rem;
                font-weight: var(--font-weight-bold);
                color: var(--color-accent);
                margin-bottom: 0.5rem;
            }

            .stat-label {
                font-size: 0.875rem;
                text-transform: uppercase;
                color: var(--color-text-secondary);
                letter-spacing: 0.05em;
            }

            .empty-state {
                text-align: center;
                padding: 2rem;
                background-color: var(--color-dark-secondary);
                border: 1px solid var(--color-border-light);
                border-radius: 4px;
            }

            .empty-state-icon {
                font-size: 3rem;
                margin-bottom: 1rem;
            }
        </style>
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
                    <h1 class="display-lg" style="margin-bottom: 1rem;">TECHNICIAN DASHBOARD</h1>
                    <p class="text-secondary">Manage your service requests and track earnings</p>
                </div>

                <!-- Success Messages -->
                @if ($message = session('success'))
                    <div class="card" style="padding: 1rem; margin-bottom: 2rem; background-color: rgba(76, 175, 80, 0.1); border: 1px solid #4caf50; color: #4caf50;">
                        {{ $message }}
                    </div>
                @endif

                <!-- Skills Badge -->
                <div style="margin-bottom: 2rem;">
                    <p style="font-size: 0.875rem; text-transform: uppercase; color: var(--color-text-secondary); margin-bottom: 0.75rem;">YOUR SKILLS:</p>
                    <div>
                        @forelse ($skills as $skill)
                            <span class="skill-badge">{{ $skill }}</span>
                        @empty
                            <p class="text-secondary">No skills added. Please update your profile.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Statistics -->
                <div class="stat-grid">
                    <div class="stat-card">
                        <div class="stat-number">{{ $activeJobsCount }}</div>
                        <div class="stat-label">Active Jobs</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $completedJobsCount }}</div>
                        <div class="stat-label">Completed Jobs</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">${{ number_format($totalEarnings, 2) }}</div>
                        <div class="stat-label">Total Earnings</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ count($pendingResponses) }}</div>
                        <div class="stat-label">Pending Responses</div>
                    </div>
                </div>

                <!-- Profile Quick Link -->
                <div style="margin-bottom: 2rem;">
                    <a href="#" class="btn btn-secondary" style="padding: 0.75rem 1.5rem;">EDIT PROFILE & SKILLS</a>
                </div>

                <!-- PENDING RESPONSES Section -->
                <div style="margin-bottom: 3rem;">
                    <h2 class="display-md" style="margin-bottom: 1.5rem;">PENDING RESPONSES</h2>
                    <p class="text-secondary" style="margin-bottom: 1.5rem;">Requests you've accepted - waiting for customer confirmation</p>

                    @forelse ($pendingResponses as $request)
                        <div class="request-card">
                            <div class="request-header">
                                <div>
                                    <div class="service-type">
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
                                    </div>
                                    <div class="request-location">
                                        📍 {{ $request->location }}
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <div style="background-color: rgba(255, 62, 0, 0.1); padding: 0.5rem 1rem; border: 1px solid var(--color-accent); border-radius: 4px;">
                                        <p style="font-size: 0.75rem; color: var(--color-accent); text-transform: uppercase; font-weight: var(--font-weight-bold);">⏳ AWAITING</p>
                                    </div>
                                </div>
                            </div>

                            <div class="request-description">
                                <strong style="text-transform: uppercase; font-size: 0.875rem; color: var(--color-text-secondary); display: block; margin-bottom: 0.5rem;">Proposed Rate</strong>
                                <span style="font-size: 1.25rem; color: var(--color-accent); font-weight: var(--font-weight-bold);">${{ number_format($request->proposed_rate, 2) }}</span>
                                <span style="color: var(--color-text-secondary); margin-left: 1rem;">(Base: ${{ number_format($request->cost - ($request->proposed_rate - $request->cost), 2) }})</span>
                            </div>

                            <div class="request-meta">
                                <div class="meta-item">
                                    <span class="meta-label">Customer Contact</span>
                                    <span class="meta-value">{{ $request->phone }}</span>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Scheduled Date</span>
                                    <span class="meta-value">{{ $request->scheduled_at->format('M d, Y') }}</span>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Scheduled Time</span>
                                    <span class="meta-value">{{ $request->scheduled_at->format('g:i A') }}</span>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Proposed</span>
                                    <span class="meta-value">{{ $request->updated_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            <div class="request-actions">
                                <a href="#" class="btn btn-secondary" style="padding: 0.75rem 1.5rem;">WITHDRAW PROPOSAL</a>
                                <a href="#" class="btn btn-secondary" style="padding: 0.75rem 1.5rem;">VIEW DETAILS</a>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <p class="text-secondary">No pending responses. Accept more requests to get started!</p>
                        </div>
                    @endforelse
                </div>

                <!-- ACTIVE JOBS Section -->
                <div style="margin-bottom: 3rem;">
                    <h2 class="display-md" style="margin-bottom: 1.5rem;">ACTIVE JOBS</h2>
                    <p class="text-secondary" style="margin-bottom: 1.5rem;">Jobs you're currently working on</p>

                    @forelse ($activeJobs as $job)
                        <div class="request-card">
                            <div class="request-header">
                                <div>
                                    <div class="service-type">
                                        @switch($job->service_type)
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
                                    </div>
                                    <div class="request-location">
                                        📍 {{ $job->location }}
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-size: 1.5rem; font-weight: var(--font-weight-bold); color: var(--color-accent);">
                                        ${{ number_format($job->cost, 2) }}
                                    </div>
                                    <p style="font-size: 0.75rem; color: var(--color-accent); text-transform: uppercase; margin-top: 0.25rem;">IN PROGRESS</p>
                                </div>
                            </div>

                            <div class="request-description">
                                <strong style="text-transform: uppercase; font-size: 0.875rem; color: var(--color-text-secondary); display: block; margin-bottom: 0.5rem;">Work Details</strong>
                                {{ Str::limit($job->description, 150) }}
                            </div>

                            <div class="request-meta">
                                <div class="meta-item">
                                    <span class="meta-label">Customer</span>
                                    <span class="meta-value">{{ $job->user->name }}</span>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Contact</span>
                                    <span class="meta-value">{{ $job->phone }}</span>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Scheduled Date</span>
                                    <span class="meta-value">{{ $job->scheduled_at->format('M d, Y') }}</span>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Started</span>
                                    <span class="meta-value">{{ $job->updated_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            <div class="request-actions">
                                <a href="#" class="btn btn-primary" style="padding: 0.75rem 1.5rem;">COMPLETE JOB</a>
                                <a href="#" class="btn btn-secondary" style="padding: 0.75rem 1.5rem;">VIEW DETAILS</a>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <p class="text-secondary">No active jobs at the moment.</p>
                        </div>
                    @endforelse
                </div>

                <!-- COMPLETED JOBS / HISTORY Section -->
                <div style="margin-bottom: 3rem;">
                    <h2 class="display-md" style="margin-bottom: 1.5rem;">JOB HISTORY</h2>
                    <p class="text-secondary" style="margin-bottom: 1.5rem;">Your completed jobs and earnings</p>

                    @forelse ($completedJobs as $job)
                        <div class="request-card" style="opacity: 0.9;">
                            <div class="request-header">
                                <div>
                                    <div class="service-type">
                                        @switch($job->service_type)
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
                                    </div>
                                    <div class="request-location">
                                        📍 {{ $job->location }}
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-size: 1.5rem; font-weight: var(--font-weight-bold); color: #4caf50;">
                                        ${{ number_format($job->cost, 2) }}
                                    </div>
                                    <p style="font-size: 0.75rem; color: #4caf50; text-transform: uppercase; margin-top: 0.25rem;">✓ COMPLETED</p>
                                </div>
                            </div>

                            <div class="request-meta">
                                <div class="meta-item">
                                    <span class="meta-label">Customer</span>
                                    <span class="meta-value">{{ $job->user->name }}</span>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Service Type</span>
                                    <span class="meta-value">
                                        @switch($job->service_type)
                                            @case('plumbing')
                                                Plumbing
                                                @break
                                            @case('electrical')
                                                Electrical
                                                @break
                                            @case('appliance')
                                                Appliance Repair
                                                @break
                                            @default
                                                {{ ucfirst(str_replace('-', ' ', $job->service_type)) }}
                                        @endswitch
                                    </span>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Completed Date</span>
                                    <span class="meta-value">{{ $job->updated_at->format('M d, Y') }}</span>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Earnings</span>
                                    <span class="meta-value" style="color: #4caf50; font-weight: var(--font-weight-bold);">+${{ number_format($job->cost, 2) }}</span>
                                </div>
                            </div>

                            <div class="request-actions">
                                <a href="#" class="btn btn-secondary" style="padding: 0.75rem 1.5rem;">VIEW CUSTOMER REVIEW</a>
                                <a href="#" class="btn btn-secondary" style="padding: 0.75rem 1.5rem;">VIEW DETAILS</a>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <p class="text-secondary">No completed jobs yet. Complete your first job to earn money!</p>
                        </div>
                    @endforelse
                </div>

                <!-- Available Service Requests Section -->
                <div>
                    <h2 class="display-md" style="margin-bottom: 1.5rem;">AVAILABLE SERVICE REQUESTS</h2>
                    <p class="text-secondary" style="margin-bottom: 2rem;">Service requests matching your skills</p>

                    @forelse ($availableRequests as $request)
                        <div class="request-card">
                            <!-- Header -->
                            <div class="request-header">
                                <div>
                                    <div class="service-type">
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
                                            @default
                                                Service Request
                                        @endswitch
                                    </div>
                                    <div class="request-location">
                                        📍 {{ $request->location }}
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-size: 1.5rem; font-weight: var(--font-weight-bold); color: var(--color-accent);">
                                        ${{ number_format($request->cost, 2) }}
                                    </div>
                                    <p style="font-size: 0.75rem; color: var(--color-text-secondary); margin-top: 0.25rem;">ESTIMATED COST</p>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="request-description">
                                <strong style="text-transform: uppercase; font-size: 0.875rem; color: var(--color-text-secondary); display: block; margin-bottom: 0.5rem;">Issue Description</strong>
                                {{ Str::limit($request->description, 150) }}
                            </div>

                            <!-- Meta Information -->
                            <div class="request-meta">
                                <div class="meta-item">
                                    <span class="meta-label">Customer Contact</span>
                                    <span class="meta-value">{{ $request->phone }}</span>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Scheduled Date</span>
                                    <span class="meta-value">{{ $request->scheduled_at->format('M d, Y') }}</span>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Scheduled Time</span>
                                    <span class="meta-value">{{ $request->scheduled_at->format('g:i A') }}</span>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Posted</span>
                                    <span class="meta-value">{{ $request->created_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="request-actions">
                                <a href="{{ route('technician.accept.create', $request) }}" class="btn btn-primary" style="padding: 0.75rem 1.5rem;">ACCEPT REQUEST</a>
                                <a href="#" class="btn btn-secondary" style="padding: 0.75rem 1.5rem;">VIEW DETAILS</a>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <div class="empty-state-icon">📭</div>
                            <h3 style="margin-bottom: 0.5rem;">NO AVAILABLE REQUESTS</h3>
                            <p class="text-secondary">There are no service requests matching your skills at the moment.</p>
                            <p class="text-secondary" style="font-size: 0.875rem; margin-top: 1rem;">Check back soon for new opportunities!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </body>
</html>
