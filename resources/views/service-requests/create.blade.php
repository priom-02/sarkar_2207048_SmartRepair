<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Create Service Request - SmartRepair</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <style>
            .pricing-control {
                background-color: var(--color-dark-tertiary);
                border: 3px solid var(--color-border-medium);
                padding: 1.25rem;
                font-family: 'Courier New', monospace;
                text-transform: uppercase;
                letter-spacing: 0.1em;
                font-weight: 600;
                font-size: 0.875rem;
                color: var(--color-text-primary);
                transition: all 0.2s ease;
                margin-bottom: 1.5rem;
            }

            .pricing-control:focus {
                border-color: var(--color-accent);
                background-color: var(--color-dark-secondary);
                outline: none;
            }

            .pricing-recap {
                background-color: var(--color-dark-secondary);
                border: 2px solid var(--color-border-light);
                border-left: 4px solid var(--color-accent);
                padding: 2rem;
                margin-bottom: 2rem;
            }

            .recap-line {
                display: flex;
                justify-content: space-between;
                padding: 0.75rem 0;
                border-bottom: 1px solid var(--color-border-light);
                font-family: 'Courier New', monospace;
                font-size: 0.875rem;
                text-transform: uppercase;
                letter-spacing: 0.05em;
            }

            .recap-line:last-child {
                border-bottom: none;
            }

            .recap-total {
                font-size: 1.25rem;
                color: var(--color-accent);
                font-weight: 700;
                padding-top: 1rem;
                border-top: 2px solid var(--color-accent);
            }

            .service-card {
                background-color: var(--color-dark-tertiary);
                border: 2px solid var(--color-border-light);
                padding: 1.5rem;
                cursor: pointer;
                transition: all 0.2s ease;
                margin-bottom: 1rem;
            }

            .service-card:hover {
                border-color: var(--color-accent);
                background-color: var(--color-dark-secondary);
            }

            .service-card.selected {
                border-color: var(--color-accent);
                background-color: rgba(255, 62, 0, 0.05);
                border-width: 3px;
            }

            .service-card h3 {
                font-size: 1rem;
                text-transform: uppercase;
                margin-bottom: 0.5rem;
                letter-spacing: 0.05em;
            }

            .service-card p {
                font-size: 0.875rem;
                color: var(--color-text-secondary);
            }

            .time-window {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 1rem;
                margin-bottom: 1.5rem;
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
                    <a href="/dashboard">Dashboard</a>
                    <span class="user-name">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary" style="padding: 0.75rem 1.5rem; font-size: 0.875rem;">SIGN OUT</button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- Create Request Content -->
        <div style="padding-top: 6rem; padding-bottom: 4rem;">
            <div class="container" style="max-width: 900px;">
                <!-- Back Link -->
                <a href="/dashboard" style="display: inline-block; margin-bottom: 2rem; color: var(--color-text-secondary); font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; transition: color 0.2s ease;" onmouseover="this.style.color='var(--color-accent)'" onmouseout="this.style.color='var(--color-text-secondary)'">← BACK TO DASHBOARD</a>

                <!-- Header -->
                <div style="margin-bottom: 3rem;">
                    <h1 class="display-lg" style="margin-bottom: 1rem;">CREATE SERVICE REQUEST</h1>
                    <p class="text-secondary">Book a trusted technician for your repair needs</p>
                </div>

                <!-- Error Messages -->
                @if($errors->any())
                    <div style="background-color: rgba(255, 62, 0, 0.1); border: 1px solid var(--color-accent); border-left: 4px solid var(--color-accent); padding: 1.5rem; margin-bottom: 2rem; border-radius: 0;">
                        <p style="color: var(--color-accent); font-weight: bold; margin-bottom: 0.5rem;">❌ Errors:</p>
                        @foreach($errors->all() as $error)
                            <p style="color: var(--color-text-secondary); font-size: 0.875rem; margin-bottom: 0.25rem;">• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <!-- Main Form -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
                    <!-- Left Column: Form -->
                    <div>
                        <form id="requestForm" action="{{ route('service-requests.store') }}" method="POST" style="display: flex; flex-direction: column; gap: 2rem;">
                            @csrf

                            <!-- Service Type Selection -->
                            <div>
                                <h2 class="display-md" style="margin-bottom: 1.5rem; border-bottom: 1px solid var(--color-border-light); padding-bottom: 1rem;">SELECT SERVICE</h2>
                                
                                <div class="service-card" onclick="selectService(this, 'plumbing', 150)">
                                    <h3>🔧 PLUMBING</h3>
                                    <p>Leaks, repairs, installations</p>
                                    <p style="color: var(--color-accent); font-weight: 600; margin-top: 0.5rem;">From $150</p>
                                </div>

                                <div class="service-card" onclick="selectService(this, 'electrical', 120)">
                                    <h3>⚡ ELECTRICAL</h3>
                                    <p>Wiring, outlets, safety issues</p>
                                    <p style="color: var(--color-accent); font-weight: 600; margin-top: 0.5rem;">From $120</p>
                                </div>

                                <div class="service-card" onclick="selectService(this, 'appliance', 100)">
                                    <h3>🔌 APPLIANCE</h3>
                                    <p>Refrigerator, washing machine, etc.</p>
                                    <p style="color: var(--color-accent); font-weight: 600; margin-top: 0.5rem;">From $100</p>
                                </div>

                                <div class="service-card" onclick="selectService(this, 'hvac', 200)">
                                    <h3>❄️ HVAC</h3>
                                    <p>Heating, cooling, maintenance</p>
                                    <p style="color: var(--color-accent); font-weight: 600; margin-top: 0.5rem;">From $200</p>
                                </div>

                                <div class="service-card" onclick="selectService(this, 'home-maintenance', 90)">
                                    <h3>🏠 HOME MAINTENANCE</h3>
                                    <p>General repairs, painting, etc.</p>
                                    <p style="color: var(--color-accent); font-weight: 600; margin-top: 0.5rem;">From $90</p>
                                </div>

                                <div class="service-card" onclick="selectService(this, 'locksmith', 110)">
                                    <h3>🔐 LOCKSMITH</h3>
                                    <p>Locks, keys, access issues</p>
                                    <p style="color: var(--color-accent); font-weight: 600; margin-top: 0.5rem;">From $110</p>
                                </div>

                                <input type="hidden" id="service_type" name="service_type" required>
                                <input type="hidden" id="base_cost" name="base_cost" required>
                            </div>

                            <!-- Date & Time Selection -->
                            <div>
                                <h2 class="display-md" style="margin-bottom: 1.5rem; border-bottom: 1px solid var(--color-border-light); padding-bottom: 1rem;">SCHEDULE APPOINTMENT</h2>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary); display: block; margin-bottom: 0.75rem;">PREFERRED DATE</label>
                                    <input type="date" id="scheduled_date" name="scheduled_at" class="pricing-control" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                </div>

                                <div>
                                    <label style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary); display: block; margin-bottom: 0.75rem;">TIME WINDOW</label>
                                    <div class="time-window">
                                        <select class="pricing-control" style="flex: 1;">
                                            <option>8:00 AM - 10:00 AM</option>
                                            <option>10:00 AM - 12:00 PM</option>
                                            <option>12:00 PM - 2:00 PM</option>
                                            <option>2:00 PM - 4:00 PM</option>
                                            <option>4:00 PM - 6:00 PM</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Location & Description -->
                            <div>
                                <h2 class="display-md" style="margin-bottom: 1.5rem; border-bottom: 1px solid var(--color-border-light); padding-bottom: 1rem;">SERVICE LOCATION & DETAILS</h2>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary); display: block; margin-bottom: 0.75rem;">ADDRESS</label>
                                    <input type="text" name="location" class="pricing-control" placeholder="Street address where service is needed" value="{{ Auth::user()->address ?? '' }}" required>
                                </div>

                                <div style="margin-bottom: 1.5rem;">
                                    <label style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary); display: block; margin-bottom: 0.75rem;">PHONE NUMBER</label>
                                    <input type="tel" name="phone" class="pricing-control" placeholder="Contact number for technician" value="{{ Auth::user()->phone ?? '' }}" required>
                                </div>

                                <div>
                                    <label style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--color-text-secondary); display: block; margin-bottom: 0.75rem;">ISSUE DESCRIPTION</label>
                                    <textarea name="description" class="pricing-control" rows="4" placeholder="Describe the problem in detail..." required></textarea>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Right Column: Pricing Recap -->
                    <div style="position: sticky; top: 100px;">
                        <div class="pricing-recap">
                            <h2 class="display-md" style="margin-bottom: 1.5rem; text-transform: uppercase;">PRICING RECAP</h2>

                            <div class="recap-line">
                                <span>SERVICE TYPE:</span>
                                <span id="recap-service">AWAITING SELECTION</span>
                            </div>

                            <div class="recap-line">
                                <span>BASE RATE:</span>
                                <span id="recap-base">$0.00</span>
                            </div>

                            <div class="recap-line">
                                <span>DISPATCH FEE:</span>
                                <span>$25.00</span>
                            </div>

                            <div class="recap-line">
                                <span>ARRIVAL WINDOW:</span>
                                <span>2 HOURS</span>
                            </div>

                            <div class="recap-line" style="border-bottom: none;">
                                <span>ESTIMATED DURATION:</span>
                                <span>2-4 HOURS</span>
                            </div>

                            <div class="recap-line recap-total">
                                <span>TOTAL ESTIMATE:</span>
                                <span id="recap-total">$0.00</span>
                            </div>

                            <p class="text-secondary" style="font-size: 0.75rem; margin-top: 1rem; line-height: 1.6;">
                                * Final cost may vary based on actual work required. Payment held in escrow until work completion and customer approval.
                            </p>
                        </div>

                        <button type="submit" form="requestForm" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1rem; text-transform: uppercase;">CONFIRM & BOOK</button>
                        <a href="/dashboard" class="btn btn-secondary" style="width: 100%; padding: 1rem; font-size: 1rem; text-transform: uppercase; text-align: center; display: block; margin-top: 1rem;">CANCEL</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer style="padding: 2rem 1.5rem; text-align: center; border-top: 1px solid var(--color-border-light); background-color: var(--color-dark-secondary);">
            <p class="text-secondary" style="font-size: 0.75rem;">&copy; 2024 SmartRepair. All rights reserved.</p>
        </footer>

        <script>
            const serviceData = {
                'plumbing': { name: 'PLUMBING', cost: 150 },
                'electrical': { name: 'ELECTRICAL', cost: 120 },
                'appliance': { name: 'APPLIANCE', cost: 100 },
                'hvac': { name: 'HVAC', cost: 200 },
                'home-maintenance': { name: 'HOME MAINTENANCE', cost: 90 },
                'locksmith': { name: 'LOCKSMITH', cost: 110 }
            };

            function selectService(element, serviceType, baseCost) {
                // Remove selection from all cards
                document.querySelectorAll('.service-card').forEach(card => {
                    card.classList.remove('selected');
                });

                // Add selection to clicked card
                element.classList.add('selected');

                // Update hidden inputs
                document.getElementById('service_type').value = serviceType;
                document.getElementById('base_cost').value = baseCost;

                // Update pricing recap
                document.getElementById('recap-service').textContent = serviceData[serviceType].name;
                document.getElementById('recap-base').textContent = '$' + baseCost.toFixed(2);

                // Calculate total (base + dispatch fee of $25)
                const total = baseCost + 25;
                document.getElementById('recap-total').textContent = '$' + total.toFixed(2);
            }
        </script>
    </body>
</html>
