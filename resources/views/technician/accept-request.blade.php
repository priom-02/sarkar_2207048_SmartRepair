<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Accept Service Request - SmartRepair</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <style>
            .rate-comparison {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 1.5rem;
                margin: 2rem 0;
            }

            .rate-box {
                background-color: var(--color-dark-secondary);
                border: 1px solid var(--color-border-light);
                padding: 1.5rem;
                text-align: center;
            }

            .rate-box.current {
                border-left: 4px solid var(--color-text-secondary);
            }

            .rate-box.proposed {
                border-left: 4px solid var(--color-accent);
            }

            .rate-label {
                font-size: 0.875rem;
                text-transform: uppercase;
                color: var(--color-text-secondary);
                margin-bottom: 0.75rem;
            }

            .rate-amount {
                font-size: 2.5rem;
                font-weight: var(--font-weight-bold);
                margin-bottom: 0.5rem;
            }

            .rate-box.current .rate-amount {
                color: var(--color-text-primary);
            }

            .rate-box.proposed .rate-amount {
                color: var(--color-accent);
            }

            .rate-increase {
                font-size: 0.875rem;
                color: var(--color-accent);
                font-weight: var(--font-weight-bold);
            }

            .request-details {
                background-color: rgba(255, 62, 0, 0.05);
                border: 1px solid var(--color-accent);
                padding: 1.5rem;
                margin-bottom: 2rem;
                border-radius: 4px;
            }

            .detail-row {
                display: flex;
                justify-content: space-between;
                padding: 0.75rem 0;
                border-bottom: 1px solid var(--color-border-light);
            }

            .detail-row:last-child {
                border-bottom: none;
            }

            .detail-label {
                text-transform: uppercase;
                font-size: 0.875rem;
                color: var(--color-text-secondary);
                font-weight: var(--font-weight-bold);
            }

            .detail-value {
                text-align: right;
            }

            .form-section {
                background-color: var(--color-dark-secondary);
                border: 1px solid var(--color-border-light);
                padding: 2rem;
                margin-bottom: 2rem;
            }

            .input-with-icon {
                display: flex;
                align-items: center;
                gap: 0.75rem;
            }

            .input-with-icon::before {
                content: "$";
                font-size: 1.5rem;
                color: var(--color-accent);
                font-weight: var(--font-weight-bold);
            }

            .input-with-icon input {
                flex: 1;
                padding: 0.875rem;
                border: 1px solid var(--color-border-light);
                background-color: var(--color-dark-base);
                color: var(--color-text-primary);
                font-size: 1.125rem;
            }

            .rate-note {
                font-size: 0.875rem;
                color: var(--color-text-secondary);
                margin-top: 1rem;
                padding: 1rem;
                background-color: rgba(255, 62, 0, 0.05);
                border-left: 2px solid var(--color-accent);
            }

            .button-group {
                display: flex;
                gap: 1rem;
                margin-top: 2rem;
            }

            @media (max-width: 767px) {
                .rate-comparison {
                    grid-template-columns: 1fr;
                }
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
                    <span class="user-name">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary" style="padding: 0.75rem 1.5rem; font-size: 0.875rem;">SIGN OUT</button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <div style="padding-top: 6rem; padding-bottom: 3rem;">
            <div class="container" style="max-width: 800px;">
                <!-- Header -->
                <div style="margin-bottom: 2rem;">
                    <a href="{{ route('technician.dashboard') }}" style="color: var(--color-accent); text-decoration: none; font-weight: var(--font-weight-bold); font-size: 0.875rem;">← BACK TO DASHBOARD</a>
                    <h1 class="display-lg" style="margin-top: 1rem; margin-bottom: 0.5rem;">ACCEPT SERVICE REQUEST</h1>
                    <p class="text-secondary">Review the details and set your proposed rate</p>
                </div>

                <!-- Service Request Details -->
                <div class="request-details">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1.5rem;">
                        <div>
                            <h2 style="font-size: 1.5rem; margin-bottom: 0.5rem;">
                                @switch($serviceRequest->service_type)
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
                            </h2>
                            <p class="text-secondary">📍 {{ $serviceRequest->location }}</p>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 0.875rem; text-transform: uppercase; color: var(--color-text-secondary); margin-bottom: 0.5rem;">Base Rate</div>
                            <div style="font-size: 1.5rem; font-weight: var(--font-weight-bold);">${{ number_format($baseRate, 2) }}</div>
                        </div>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Customer Phone</span>
                        <span class="detail-value">{{ $serviceRequest->phone }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Scheduled Date</span>
                        <span class="detail-value">{{ $serviceRequest->scheduled_at->format('M d, Y') }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Scheduled Time</span>
                        <span class="detail-value">{{ $serviceRequest->scheduled_at->format('g:i A') }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Issue Description</span>
                        <span class="detail-value" style="text-align: right; max-width: 60%;">{{ $serviceRequest->description }}</span>
                    </div>
                </div>

                <!-- Rate Setting Form -->
                <form action="{{ route('technician.accept.store', $serviceRequest) }}" method="POST" class="form-section">
                    @csrf
                    
                    <h3 style="text-transform: uppercase; margin-bottom: 1.5rem; font-size: 1rem;">SET YOUR PROPOSED RATE</h3>

                    <!-- Rate Input -->
                    <div class="form-group" style="margin-bottom: 2rem;">
                        <label style="text-transform: uppercase; font-size: 0.875rem; margin-bottom: 0.75rem; display: block;">Proposed Rate (Minimum: ${{ number_format($baseRate, 2) }})</label>
                        <div class="input-with-icon">
                            <input 
                                type="number" 
                                name="proposed_rate" 
                                step="0.01" 
                                min="{{ $baseRate }}" 
                                value="{{ old('proposed_rate', $baseRate) }}"
                                required
                                placeholder="Enter your proposed rate"
                            />
                        </div>
                        <div class="rate-note">
                            💡 You can increase the rate based on job complexity. The customer will see both rates and confirm or reject your proposal.
                        </div>
                    </div>

                    <!-- Rate Comparison Preview -->
                    <div class="rate-comparison">
                        <div class="rate-box current">
                            <div class="rate-label">Customer Base Rate</div>
                            <div class="rate-amount">${{ number_format($baseRate, 2) }}</div>
                        </div>
                        <div class="rate-box proposed">
                            <div class="rate-label">Your Proposed Rate</div>
                            <div class="rate-amount" id="proposedRateDisplay">${{ number_format($baseRate, 2) }}</div>
                            <div class="rate-increase" id="increaseDisplay"></div>
                        </div>
                    </div>

                    <!-- Validation Errors -->
                    @if ($errors->any())
                        <div style="background-color: rgba(255, 62, 0, 0.1); border: 1px solid var(--color-accent); padding: 1rem; margin-bottom: 1.5rem; border-radius: 4px;">
                            <p style="color: var(--color-accent); font-weight: var(--font-weight-bold); margin-bottom: 0.5rem;">Please fix errors:</p>
                            @foreach ($errors->all() as $error)
                                <p style="color: var(--color-text-secondary); font-size: 0.875rem;">• {{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <!-- Buttons -->
                    <div class="button-group">
                        <button type="submit" class="btn btn-primary" style="flex: 1; padding: 1rem;">PROPOSE RATE & ACCEPT</button>
                        <a href="{{ route('technician.dashboard') }}" class="btn btn-secondary" style="flex: 1; padding: 1rem; text-decoration: none; text-align: center;">CANCEL</a>
                    </div>
                </form>
            </div>
        </div>

        <script>
            const proposedRateInput = document.querySelector('input[name="proposed_rate"]');
            const proposedRateDisplay = document.getElementById('proposedRateDisplay');
            const increaseDisplay = document.getElementById('increaseDisplay');
            const baseRate = {{ $baseRate }};

            function updateRateDisplay() {
                const proposed = parseFloat(proposedRateInput.value) || baseRate;
                proposedRateDisplay.textContent = '$' + proposed.toFixed(2);
                
                const increase = proposed - baseRate;
                if (increase > 0) {
                    increaseDisplay.textContent = '+$' + increase.toFixed(2) + ' increase';
                } else {
                    increaseDisplay.textContent = '';
                }
            }

            proposedRateInput.addEventListener('input', updateRateDisplay);
        </script>
    </body>
</html>
